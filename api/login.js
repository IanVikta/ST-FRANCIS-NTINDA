const html = `<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <meta name="theme-color" content="#152b40">
  <title>Staff Sign In · St. Francis Day &amp; Boarding Primary School Ntinda</title>
  <link rel="icon" href="/assets/img/bdg.png" type="image/png">
  <link rel="apple-touch-icon" href="/assets/img/bdg.png">
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root {
      --sf-font-heading: 'Manrope', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
      --sf-font-body: 'DM Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
      --sf-navy: #152b40;
      --sf-navy-900: #0f2133;
      --sf-red: #be2438;
      --sf-red-hover: #9c1b2c;
    }
    * { box-sizing: border-box; }
    body {
      font-family: var(--sf-font-body);
      font-size: 16px;
      line-height: 1.6;
      color: var(--sf-navy);
      min-height: 100dvh;
      margin: 0;
      display: grid;
      place-items: center;
      padding: 20px;
      background:
        linear-gradient(128deg, rgba(15, 33, 51, 0.93), rgba(21, 43, 64, 0.85)),
        url('/assets/img/education/cover.jpg') center / cover no-repeat;
    }
    .login-card {
      width: 100%;
      max-width: 450px;
      background: #ffffff;
      border-radius: 18px;
      box-shadow: 0 28px 80px rgba(8, 22, 36, 0.34);
      overflow: hidden;
    }
    .login-heading {
      text-align: center;
      background: var(--sf-navy);
      color: #ffffff;
      padding: 28px 28px 22px;
      border-bottom: 4px solid var(--sf-red);
    }
    .login-heading img {
      width: 68px;
      height: 68px;
      object-fit: contain;
      background: #ffffff;
      border-radius: 50%;
      padding: 5px;
      margin-bottom: 10px;
    }
    .login-heading h1 {
      font-family: var(--sf-font-heading);
      font-size: 1.35rem;
      font-weight: 700;
      letter-spacing: -0.015em;
      margin: 0 0 4px;
    }
    .login-heading p {
      margin: 0;
      color: #cbd5e1;
      font-size: 0.875rem;
    }
    .login-form { padding: 28px; }
    .notice {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      padding: 11px 14px;
      border-radius: 10px;
      color: #334155;
      font-size: 0.825rem;
      margin-bottom: 18px;
    }
    .form-label { font-weight: 600; font-size: 0.875rem; color: var(--sf-navy); }
    .form-control {
      font-family: var(--sf-font-body);
      font-size: 0.95rem;
      min-height: 46px;
      border-radius: 10px;
      border-color: #cbd5e1;
    }
    .form-control:focus {
      border-color: var(--sf-red);
      box-shadow: 0 0 0 3px rgba(190, 36, 56, 0.14);
    }
    .submit-btn {
      font-family: var(--sf-font-body);
      font-size: 0.95rem;
      background: var(--sf-red);
      color: #ffffff;
      border: 0;
      border-radius: 10px;
      padding: 13px 18px;
      font-weight: 700;
      width: 100%;
      margin-top: 8px;
      cursor: pointer;
      transition: background-color 160ms ease;
    }
    .submit-btn:hover { background: var(--sf-red-hover); }
    .submit-btn:disabled { opacity: 0.7; cursor: wait; }
    .login-footer {
      display: flex;
      justify-content: space-between;
      gap: 16px;
      border-top: 1px solid #e2e8f0;
      padding-top: 16px;
      margin-top: 22px;
      font-size: 0.825rem;
    }
    .login-footer a { color: var(--sf-navy); text-decoration: none; font-weight: 600; }
    .login-footer a:hover { color: var(--sf-red); }
    :focus-visible { outline: 3px solid #145c92; outline-offset: 2px; }
  </style>
</head>
<body>
  <main class="login-card">
    <div class="login-heading">
      <a href="/index.html" aria-label="Return to St. Francis home page"><img src="/assets/img/bdg.png" width="68" height="68" alt="St. Francis Primary School Badge"></a>
      <h1>Staff Administration</h1>
      <p>St. Francis Day &amp; Boarding Primary School &middot; Ntinda</p>
    </div>
    <div class="login-form">
      <div class="notice"><i class="bi bi-shield-lock me-1" aria-hidden="true"></i> Authorised school staff only. Sign in with your assigned administrator credentials.</div>
      <div id="loginAlert" class="alert alert-danger d-none" role="alert"></div>
      <form id="staffLoginForm" method="post" action="/api/login" novalidate autocomplete="on">
        <div class="mb-3">
          <label class="form-label" for="username">Administrator email / username</label>
          <input id="username" name="username" type="text" autocomplete="username" class="form-control" required minlength="3" maxlength="120" placeholder="e.g. admin@stfrancisntinda.sc.ug">
          <div class="invalid-feedback" id="usernameError"></div>
        </div>
        <div class="mb-3">
          <label class="form-label" for="password">Password</label>
          <div class="input-group">
            <input id="password" name="password" type="password" autocomplete="current-password" class="form-control" required minlength="6" maxlength="128" placeholder="Enter your password">
            <button type="button" class="btn btn-outline-secondary" id="showPassword" aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
          </div>
          <div class="invalid-feedback d-block" id="passwordError"></div>
        </div>
        <button type="submit" class="submit-btn" id="loginSubmitBtn"><i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> Sign in securely</button>
      </form>
      <div class="login-footer">
        <a href="/index.html"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>School website</a>
        <a href="/contact.html">Need assistance?</a>
      </div>
    </div>
  </main>
  <script>
    (function () {
      const form = document.getElementById('staffLoginForm');
      const userEl = document.getElementById('username');
      const passEl = document.getElementById('password');
      const userErr = document.getElementById('usernameError');
      const passErr = document.getElementById('passwordError');
      const alertBox = document.getElementById('loginAlert');
      const submitBtn = document.getElementById('loginSubmitBtn');
      const toggleBtn = document.getElementById('showPassword');

      const sanitize = (v) => String(v || '').replace(/[\\u0000-\\u001F\\u007F<>]/g, '').trim();

      toggleBtn.addEventListener('click', function () {
        const show = passEl.type === 'password';
        passEl.type = show ? 'text' : 'password';
        this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        this.firstElementChild.className = 'bi ' + (show ? 'bi-eye-slash' : 'bi-eye');
      });

      [userEl, passEl].forEach((el) => {
        el.addEventListener('input', () => {
          el.classList.remove('is-invalid');
          userErr.textContent = '';
          passErr.textContent = '';
          alertBox.classList.add('d-none');
        });
      });

      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const username = sanitize(userEl.value);
        const password = passEl.value;
        userEl.value = username;
        let valid = true;

        if (username.length < 3 || username.length > 120) {
          userEl.classList.add('is-invalid');
          userErr.textContent = 'Please enter a valid staff username or email address.';
          valid = false;
        }
        if (password.length < 6) {
          passEl.classList.add('is-invalid');
          passErr.textContent = 'Password must be at least 6 characters.';
          valid = false;
        }
        if (!valid) {
          (userEl.classList.contains('is-invalid') ? userEl : passEl).focus();
          return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Signing in…';
        try {
          const fd = new FormData();
          fd.append('username', username);
          fd.append('password', password);
          const res = await fetch('/api/login', { method: 'POST', body: fd });
          const text = (await res.text()).trim();
          alertBox.textContent = text || 'Staff login is not configured for this deployment.';
          alertBox.classList.remove('d-none');
        } catch {
          alertBox.textContent = 'Unable to reach the authentication service. Please try again.';
          alertBox.classList.remove('d-none');
        } finally {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> Sign in securely';
        }
      });
    })();
  </script>
</body>
</html>`;

export async function GET() {
  return new Response(html, {
    status: 200,
    headers: { 'Content-Type': 'text/html; charset=utf-8', 'Cache-Control': 'no-store' }
  });
}

export async function POST(request) {
  try {
    const contentType = request.headers.get('content-type') || '';
    if (contentType.includes('multipart/form-data') || contentType.includes('application/x-www-form-urlencoded')) {
      const fd = await request.formData();
      const username = String(fd.get('username') ?? '').replace(/[\u0000-\u001F\u007F<>]/g, '').trim();
      const password = String(fd.get('password') ?? '');
      if (username.length < 3 || password.length < 6) {
        return new Response('Please enter a valid administrator username and password.', {
          status: 400,
          headers: { 'Content-Type': 'text/plain; charset=utf-8', 'Cache-Control': 'no-store' }
        });
      }
    }
  } catch {
    return new Response('Invalid login request.', { status: 400 });
  }
  return new Response('Staff login is not configured for this Vercel deployment. Please sign in via the school PHP server or contact the ICT administrator.', {
    status: 503,
    headers: { 'Content-Type': 'text/plain; charset=utf-8', 'Cache-Control': 'no-store' }
  });
}
