export async function GET() { return new Response(null,{status:302,headers:{Location:'/admin/login.php','Cache-Control':'no-store'}}); }
