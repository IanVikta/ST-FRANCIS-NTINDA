import { EMAIL_REGEX, NAME_REGEX, readFields, sendSchoolMail, linesFrom } from './_mail.js';
export async function POST(request) {
  try {
    const fields = readFields(await request.formData(), [['name',120],['email',180],['program',150],['phone',60],['message',3000]]);
    if (!NAME_REGEX.test(fields.name))
      return new Response('Name should only contain letters (no numbers).', { status:400 });
    if (!fields.program || !EMAIL_REGEX.test(fields.email))
      return new Response('Please enter your name, program and a valid email.', { status:400 });
    const result = await sendSchoolMail('Admission information request: ' + fields.program, linesFrom(fields), { replyTo:fields.email });
    return new Response(result.ok ? 'OK' : result.message, { status:result.ok ? 200 : result.status });
  } catch { return new Response('Unable to submit the request.', { status:400 }); }
}
