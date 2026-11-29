import assert from 'node:assert/strict';
import { POST as contact } from '../api/contact.js';
import { POST as newsletter } from '../api/newsletter.js';
import { POST as tour } from '../api/schedule_tour.js';
import { POST as admission } from '../api/admission_submit.js';
import { GET as adminGet, POST as adminPost } from '../api/admin.js';
function request(fields) {
  const form = new FormData();
  for (const [key,value] of Object.entries(fields)) form.append(key,value);
  return new Request('https://example.test/forms/contact.php',{method:'POST',body:form});
}
const form = {
 student_first_name:'Example',student_last_name:'Pupil',student_dob:'2017-01-02',student_gender:'Female',student_nationality:'Ugandan',student_address:'Kampala',student_grade:'P.2',guardian1_fullname:'Example Parent',guardian1_relationship:'Parent',guardian1_phone_primary:'0700000000',guardian1_email:'parent@example.org',emergency_fullname:'Example Guardian',emergency_phone_primary:'0700000000',emergency_address:'Kampala',immunization_status:'Up to date',parent_signature:'Example Parent',signature_date:'2026-11-29'
};
for (const key of ['RESEND_API_KEY','SCHOOL_NOTIFICATION_EMAIL','SCHOOL_FROM_EMAIL']) delete process.env[key];
assert.equal((await contact(request({name:'Example',email:'parent@example.org',subject:'Hello',message:'Please call'}))).status,503,'Unconfigured contact must not fake success');
assert.equal((await newsletter(request({email:'parent@example.org'}))).status,503,'Unconfigured newsletter must not fake success');
assert.equal((await tour(request({name:'Example',email:'parent@example.org',phone:'0700000000',date:'2026-12-04',time:'10:00'}))).status,503,'Unconfigured tour must not fake success');
assert.equal((await admission(request(form))).status,503,'Unconfigured pupil application must not fake success');
assert.equal((await adminGet(new Request('https://example.test/api/admin'))).status,403,'Private admin data must not be public');
assert.equal((await adminPost()).status,403,'Admin mutations must not be public');
const oldFetch=globalThis.fetch;
let sent=[];
globalThis.fetch=async (_url,init) => {sent.push(JSON.parse(init.body));return Response.json({id:'fake_message_id'},{status:200});};
process.env.RESEND_API_KEY='test_key';
process.env.SCHOOL_NOTIFICATION_EMAIL='school@example.org';
process.env.SCHOOL_FROM_EMAIL='website@example.org';
assert.equal((await contact(request({name:'Example',email:'parent@example.org',subject:'Admissions',message:'Interested'}))).status,200);
assert.equal((await newsletter(request({email:'parent@example.org'}))).status,200);
assert.equal((await tour(request({name:'Example',email:'parent@example.org',phone:'0700000000',date:'2026-12-04',time:'10:00'}))).status,200);
const application = await admission(request(form));
assert.equal(application.status,200);
assert.match((await application.json()).reference, /^SFP-20\d{2}-[A-F0-9]{8}$/);
assert.equal(sent.length,4);
assert.equal(sent[0].reply_to,'parent@example.org');
assert.match(sent[3].text,/Student First Name: Example/);
globalThis.fetch=oldFetch;
console.log('PASS — Vercel forms fail closed, simulated email delivery works, admin API denied');
