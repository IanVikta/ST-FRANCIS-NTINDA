import { EMAIL_REGEX, NAME_REGEX, readFields, sendSchoolMail, linesFrom } from './_mail.js';
export async function POST(request) {
  try {
    const fields = readFields(await request.formData(), [['name',120],['email',180],['phone',50],['date',50],['time',50],['message',3000]]);
    if (!NAME_REGEX.test(fields.name))
      return Response.json({success:false,message:'Name should only contain letters (no numbers).'},{status:400});
    if (!fields.phone || !fields.date || !fields.time || !EMAIL_REGEX.test(fields.email))
      return Response.json({success:false,message:'Please complete all required tour details.'},{status:400});
    const delivered = await sendSchoolMail('Campus tour request: ' + fields.date, linesFrom(fields), {replyTo:fields.email});
    return Response.json({success:delivered.ok,message:delivered.ok ? 'Your request has been sent to the school. Our office will contact you to confirm the tour.' : delivered.message},{status:delivered.ok?200:delivered.status});
  } catch { return Response.json({success:false,message:'Unable to submit tour request.'},{status:400}); }
}
