<?php
require_once __DIR__ . '/auth.php';
sfAdminSession();
header('Location: ' . (sfAdminIsAuthenticated() ? 'dashboard.php' : 'login.php'), true, 302);
exit;
