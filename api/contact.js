import { EMAIL_REGEX, NAME_REGEX, readFields, sendSchoolMail, linesFrom, onlyPost } from './_mail.js';
export async function POST(request) {
  const wrongMethod = onlyPost(request); if (wrongMethod) return wrongMethod;
  try {
    const values = readFields(await request.formData(), [['name', 120],['email', 180],['subject', 200],['message', 5000]]);
    if (!NAME_REGEX.test(values.name))
      return new Response('Name should only contain letters (no numbers).', { status: 400 });
    if (!values.subject || !values.message || !EMAIL_REGEX.test(values.email))
      return new Response('Please complete all fields with a valid email address.', { status: 400 });
    const result = await sendSchoolMail('Website enquiry: ' + values.subject, linesFrom(values), { replyTo: values.email });
    return new Response(result.ok ? 'OK' : result.message, { status: result.ok ? 200 : result.status, headers: { 'Content-Type': 'text/plain; charset=utf-8' } });
  } catch { return new Response('Could not process the enquiry.', { status: 400 }); }
}
