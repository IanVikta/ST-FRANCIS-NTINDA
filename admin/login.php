<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
sfAdminSession();
if (isset($_GET['logout'])) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', ['expires' => time()-3600, 'path' => $p['path'], 'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Strict']);
    }
    session_destroy();
    header('Location: login.php?logged_out=1', true, 303); exit;
}
if (sfAdminIsAuthenticated()) { header('Location: dashboard.php', true, 302); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = strtolower(trim((string) ($_POST['username'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $configuredUser = strtolower(trim((string) getenv('STFRANCIS_ADMIN_USER')));
    $configuredHash = (string) getenv('STFRANCIS_ADMIN_PASSWORD_HASH');
    $attempts = $_SESSION['sf_failed_attempts'] ?? [];
    $attempts = array_values(array_filter($attempts, fn($time) => time()-(int)$time < 900));
    if (!sfAdminCheckCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Please reload the page and try again.';
    } elseif (count($attempts) >= 5) {
        $error = 'Too many attempts. Try again in 15 minutes.';
    } elseif ($configuredUser === '' || $configuredHash === '') {
        $error = 'Staff sign-in is not yet configured. Please contact the website administrator.';
    } elseif (hash_equals($configuredUser, $user) && password_verify($password, $configuredHash)) {
        session_regenerate_id(true);
        $_SESSION['sf_admin_id'] = $configuredUser;
        $_SESSION['sf_admin_login_time'] = time();
        $_SESSION['sf_failed_attempts'] = [];
        $_SESSION['sf_admin_csrf'] = bin2hex(random_bytes(24));
        header('Location: dashboard.php', true, 303); exit;
    } else {
        $attempts[] = time();
        $_SESSION['sf_failed_attempts'] = $attempts;
        $error = 'Invalid username or password.';
    }
}
$logout = isset($_GET['logged_out']);
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow"><meta name="theme-color" content="#152b40">
<title>Staff Sign In · St. Francis Primary School Ntinda</title>
<link rel="icon" href="../assets/img/bdg.png">
<link href="https://fonts.googleapis.com" rel="preconnect">
<link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
<link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/vendor/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--sf-font-heading:'Manrope',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;--sf-font-body:'DM Sans',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;font-family:var(--sf-font-body);color:#152b40}*{box-sizing:border-box}
body{font-family:var(--sf-font-body);font-size:16px;line-height:1.6;min-height:100dvh;margin:0;display:grid;place-items:center;padding:22px;background:linear-gradient(128deg,rgba(15,37,59,.92),rgba(21,48,73,.84)),url('../assets/img/education/cover.jpg') center/cover}
.login-card{width:100%;max-width:450px;background:#fff;border-radius:18px;box-shadow:0 30px 90px rgba(0,0,0,.27);overflow:hidden}
.login-heading{text-align:center;background:#152b40;color:#fff;padding:29px 29px 23px;border-bottom:4px solid #be2438}
.login-heading img{width:70px;height:70px;object-fit:contain;background:#fff;border-radius:50%;padding:5px;margin-bottom:10px}
.login-heading h1{font-family:var(--sf-font-heading);font-size:1.35rem;font-weight:700;letter-spacing:-0.015em;margin:0 0 4px}.login-heading p{margin:0;color:#cbd5e1;font-size:0.875rem}
.login-form{padding:30px}.form-label{font-weight:600;font-size:0.875rem}.form-control{font-family:var(--sf-font-body);font-size:0.95rem;min-height:48px;border-radius:10px}
.submit{font-family:var(--sf-font-body);font-size:0.95rem;background:#be2438;color:#fff;border:0;border-radius:10px;padding:13px 18px;font-weight:700;width:100%;margin-top:10px;cursor:pointer}
.submit:hover{background:#9c1b2c}.login-footer{display:flex;justify-content:space-between;gap:16px;border-top:1px solid #e2e8f0;padding-top:18px;margin-top:24px;font-size:0.8125rem}
.login-footer a{color:#152b40}.notice{background:#f8fafc;border:1px solid #e2e8f0;padding:11px 14px;border-radius:8px;color:#334155;font-size:0.8125rem;margin-bottom:20px}
:focus-visible{outline:3px solid #145c92;outline-offset:3px}
</style></head><body><main class="login-card"><div class="login-heading">
<a href="../index.html"><img src="../assets/img/bdg.png" alt="St. Francis school badge"></a>
<h1>Staff Administration</h1><p>St. Francis Day &amp; Boarding Primary School · Ntinda</p></div>
<div class="login-form"><div class="notice"><i class="bi bi-shield-lock me-1" aria-hidden="true"></i> Authorised staff only. Sign in using your assigned administrator credentials.</div>
<?php if ($logout): ?><p class="alert alert-success" role="status">You have signed out securely.</p><?php endif; ?>
<?php if ($error !== ''): ?><p class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post" action="login.php" id="phpStaffLoginForm" autocomplete="on" novalidate>
<input type="hidden" name="csrf_token" value="<?= htmlspecialchars(sfAdminCsrf(), ENT_QUOTES, 'UTF-8') ?>">
<div id="clientLoginErr" class="alert alert-danger d-none" role="alert"></div>
<div class="mb-3"><label class="form-label" for="username">Administrator email / username</label><input id="username" name="username" type="text" autocomplete="username" class="form-control" required minlength="3" maxlength="120" placeholder="e.g. admin@stfrancisntinda.sc.ug"></div>
<div class="mb-3"><label class="form-label" for="password">Password</label><div class="input-group"><input id="password" name="password" type="password" autocomplete="current-password" class="form-control" required minlength="6" maxlength="128" placeholder="Enter your password"><button type="button" class="btn btn-outline-secondary" id="showPassword" aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button></div></div>
<button type="submit" class="submit" id="phpLoginSubmit"><i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> Sign in securely</button></form>
<div class="login-footer"><a href="../index.html"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>School website</a><a href="../contact.html">Need assistance?</a></div></div></main>
<script>
document.getElementById('showPassword').addEventListener('click',function(){const i=document.getElementById('password');const show=i.type==='password';i.type=show?'text':'password';this.setAttribute('aria-label',show?'Hide password':'Show password');this.firstElementChild.className='bi '+(show?'bi-eye-slash':'bi-eye')});
document.getElementById('phpStaffLoginForm').addEventListener('submit',function(e){const u=document.getElementById('username'),p=document.getElementById('password'),err=document.getElementById('clientLoginErr');u.value=u.value.replace(/[\u0000-\u001F\u007F<>]/g,'').trim();if(u.value.length<3||p.value.length<6){e.preventDefault();err.textContent='Please enter a valid administrator username (3+ characters) and password (6+ characters).';err.classList.remove('d-none');(u.value.length<3?u:p).focus();return;}err.classList.add('d-none');const btn=document.getElementById('phpLoginSubmit');btn.disabled=true;btn.textContent='Signing in…';});
</script>
</body></html>
