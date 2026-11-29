import fs from 'node:fs';
import path from 'node:path';
function publicAlbums() {
  try {
    const file=path.join(process.cwd(),'data','gallery.json');
    if (!fs.existsSync(file)) return [];
    const parsed=JSON.parse(fs.readFileSync(file,'utf8'));
    return Array.isArray(parsed) ? parsed : [];
  } catch {return [];}
}
export async function GET(request) {
  if (new URL(request.url).searchParams.get('action') === 'public_gallery')
    return Response.json({success:true,gallery:publicAlbums()},{headers:{'Cache-Control':'public, max-age=60'}});
  return Response.json({success:false,message:'The staff API requires a secure backend deployment.'},{status:403});
}
export async function POST() {
  return Response.json({success:false,message:'Administrative changes are not available on a stateless deployment.'},{status:403});
}
