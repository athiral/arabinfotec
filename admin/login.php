<?php
require_once __DIR__ . '/auth.php';

if (ait_admin_is_logged_in()) {
    header('Location: ' . ait_admin_base_path() . '/blogs');
    exit;
}

$error = '';
$usernameValue = 'admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = (string)($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $usernameValue = $username;

    if (ait_admin_attempt_login($username, $password)) {
        header('Location: ' . ait_admin_base_path() . '/blogs');
        exit;
    }

    $error = 'Invalid username or password. Please try again.';
}

$adminBase = ait_admin_base_path();
$siteBase = ait_site_base_path();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <meta name="robots" content="noindex, nofollow"/>
  <title>Arabinfotec Admin Login</title>
  <link rel="icon" type="image/svg+xml" href="<?php echo htmlspecialchars($siteBase, ENT_QUOTES, 'UTF-8'); ?>favicon.svg"/>
  <link rel="stylesheet" href="<?php echo htmlspecialchars($siteBase, ENT_QUOTES, 'UTF-8'); ?>fonts.css"/>
  <link rel="stylesheet" href="<?php echo htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8'); ?>/admin.css?v=1.3"/>
</head>
<body class="admin-body">
  <div class="admin-login-page">
    <div class="admin-login-card">
      <div class="admin-login-brand">
        <img src="<?php echo htmlspecialchars($siteBase, ENT_QUOTES, 'UTF-8'); ?>assets/logo.png" alt="Arabinfotec"/>
      </div>
      <h1 class="admin-login-title">Admin Login</h1>

      <?php if ($error !== ''): ?>
        <div class="admin-login-error" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <form method="POST" action="<?php echo htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8'); ?>/login" autocomplete="on">
        <div class="admin-field">
          <label class="admin-field-label" for="admin-username">Username</label>
          <div class="admin-input-group">
            <span class="admin-input-icon" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5z"/>
              </svg>
            </span>
            <input
              type="text"
              id="admin-username"
              name="username"
              value="<?php echo htmlspecialchars($usernameValue, ENT_QUOTES, 'UTF-8'); ?>"
              placeholder="Enter username"
              required
              autocomplete="username"
            />
          </div>
        </div>

        <div class="admin-field">
          <label class="admin-field-label" for="admin-password">Password</label>
          <div class="admin-input-group">
            <span class="admin-input-icon" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1s3.1 1.39 3.1 3.1v2z"/>
              </svg>
            </span>
            <input
              type="password"
              id="admin-password"
              name="password"
              placeholder="••••••••••••"
              required
              autocomplete="current-password"
            />
          </div>
        </div>

        <button type="submit" class="admin-login-btn">
          <span>Sign In</span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
            <polyline points="10 17 15 12 10 7"/>
            <line x1="15" y1="12" x2="3" y2="12"/>
          </svg>
        </button>
      </form>
    </div>
  </div>
</body>
</html>
