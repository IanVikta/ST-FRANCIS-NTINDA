import { EMAIL_REGEX, readFields, sendSchoolMail, linesFrom } from './_mail.js';
export async function POST(request) {
  try {
    const fields = readFields(await request.formData(), [['email',180]]);
    if (!EMAIL_REGEX.test(fields.email)) return Response.json({success:false, message:'Please provide a valid email.'}, {status:400});
    const delivered = await sendSchoolMail('Newsletter signup request', linesFrom(fields));
    return Response.json({ success:delivered.ok, message:delivered.ok ? 'Your newsletter signup request has been sent to the school.' : delivered.message }, { status:delivered.ok ? 200 : delivered.status });
  } catch { return Response.json({success:false,message:'Could not process subscription.'},{status:400}); }
}
