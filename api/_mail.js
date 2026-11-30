/** Vercel form delivery. Set RESEND_API_KEY, SCHOOL_NOTIFICATION_EMAIL,
 *  and SCHOOL_FROM_EMAIL in Vercel project environment variables. */
export const EMAIL_REGEX = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
export const NAME_REGEX = /^[\p{L}\s'.-]{2,120}$/u;
const maxText = (value, limit = 4000, singleLine = false) => {
  let clean = String(value ?? '')
    .replace(/[\u0000-\u0008\u000B\u000C\u000E-\u001F\u007F]/g, '')
    .replace(/<[^>]*>/g, '');
  clean = singleLine ? clean.replace(/[\r\n]+/g, ' ').replace(/\s+/g, ' ').trim() : clean.trim();
  return clean.slice(0, limit);
};
const err = (message, status = 400) => ({ ok: false, message, status });
export function readFields(formData, fields) {
  const output = {};
  for (const [name, length = 200] of fields) {
    output[name] = maxText(formData.get(name), length, length <= 250);
  }
  return output;
}
export async function sendSchoolMail(subject, content, options = {}) {
  const key = process.env.RESEND_API_KEY;
  const to = process.env.SCHOOL_NOTIFICATION_EMAIL;
  const from = process.env.SCHOOL_FROM_EMAIL;
  if (!key || !to || !from) return err('Online submissions are not configured yet. Please contact the school directly.', 503);
  if (!EMAIL_REGEX.test(to) || !EMAIL_REGEX.test(from)) return err('The email service is not configured correctly.', 503);
  const payload = {
    from: `St. Francis School <${from}>`,
    to: [to],
    subject: maxText(subject, 160),
    text: maxText(content, 35000)
  };
  if (options.replyTo && EMAIL_REGEX.test(options.replyTo)) payload.reply_to = options.replyTo;
  if (options.attachments?.length) payload.attachments = options.attachments;
  try {
    const response = await fetch('https://api.resend.com/emails', {
      method: 'POST',
      headers: { Authorization: `Bearer ${key}`, 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
      signal: AbortSignal.timeout(12000)
    });
    if (!response.ok) return err('We could not deliver your submission right now. Please call +256 752 619 656.', 502);
    return { ok: true };
  } catch {
    return err('We could not contact the school mail service. Please call +256 752 619 656.', 502);
  }
}
export function linesFrom(fields) {
  return Object.entries(fields).map(([key, value]) => `${key.replaceAll('_',' ').replace(/\b\w/g, c => c.toUpperCase())}: ${value}`).join('\n');
}
export function onlyPost(request) {
  if (request.method !== 'POST') return new Response('Method not allowed', { status: 405, headers: { Allow: 'POST' } });
  return null;
}
