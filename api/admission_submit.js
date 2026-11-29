import { randomBytes } from 'node:crypto';
import { EMAIL_REGEX, sendSchoolMail, linesFrom } from './_mail.js';
const required = ['student_first_name','student_last_name','student_dob','student_gender','student_nationality','student_address','student_grade','guardian1_fullname','guardian1_relationship','guardian1_phone_primary','guardian1_email','emergency_fullname','emergency_phone_primary','emergency_address','immunization_status','parent_signature','signature_date'];
const supportedTypes = new Set(['application/pdf','image/jpeg','image/png']);
export async function POST(request) {
  try {
    const form = await request.formData();
    const missing = required.filter(key => !String(form.get(key) || '').trim());
    if (missing.length) return Response.json({success:false,message:'Please complete: '+ missing.slice(0,5).join(', ') + (missing.length>5?' and other required fields.':'.')},{status:400});
    const guardianEmail = String(form.get('guardian1_email')||'').trim();
    if (!EMAIL_REGEX.test(guardianEmail)) return Response.json({success:false,message:'A valid guardian email is required.'},{status:400});
    const ref = `SFP-${new Date().getFullYear()}-${randomBytes(4).toString('hex').toUpperCase()}`;
    const fields = {};
    const attachments = [];
    let totalBytes = 0;
    for (const [name, value] of form.entries()) {
      if (typeof value === 'string') {
        fields[name] = value.trim().slice(0,3000);
      } else if (value && value.size > 0) {
        if (!supportedTypes.has(value.type) || value.size > 3_000_000) return Response.json({success:false,message:'Please upload PDF, JPG or PNG files smaller than 3 MB each.'},{status:413});
        totalBytes += value.size;
        if (totalBytes > 3_500_000) return Response.json({success:false,message:'Total attachment size is too large for online delivery. Please contact Admissions.'},{status:413});
        attachments.push({ filename: value.name.replace(/[^a-zA-Z0-9._-]/g,'_').slice(0,120), content:Buffer.from(await value.arrayBuffer()).toString('base64') });
      }
    }
    const delivered = await sendSchoolMail('New school admission application — ' + ref, `Application reference: ${ref}\n\n${linesFrom(fields)}`, {replyTo:guardianEmail,attachments});
    if (!delivered.ok) return Response.json({success:false,message:delivered.message},{status:delivered.status});
    return Response.json({success:true,reference:ref,message:`The school has received your application by email. Reference: ${ref}. Please keep your PDF copy for your records.`});
  } catch { return Response.json({success:false,message:'Unable to deliver the application. Please contact Admissions at +256 752 619 656.'},{status:400}); }
}
