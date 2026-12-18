<?php
require_once __DIR__ . '/../common/constants.php';
require_once __DIR__ . '/../include/security.php';
require_once __DIR__ . '/../include/class.dbconnection.php';
require_once __DIR__ . '/../include/apputils.php';
require_once __DIR__ . '/../include/DailyLogger.php';

boot_session();

$token = trim((string) ($_POST['token'] ?? $_GET['token'] ?? ''));
$error = '';
$success = '';
$tokenValid = false;

$db = new Database();

if ($token !== '' && preg_match('/^[a-f0-9]{16,128}$/i', $token) === 1) {
    $matchedUser = $db->fetchOne(
        'SELECT uuid FROM users WHERE reset_token = ? AND token_expiry > NOW() AND delete_status = 1 LIMIT 1',
        's',
        [$token]
    );
    $tokenValid = $matchedUser !== null;
}

if (is_post()) {
    require_csrf(ADMIN_URL . 'reset-the-password.php?token=' . rawurlencode($token));

    $newPass = (string) ($_POST['password'] ?? '');
    $confirmPass = (string) ($_POST['confirm_password'] ?? '');

    if (!$tokenValid || empty($matchedUser['uuid'])) {
        $error = 'This password reset link is invalid or has expired. Please request a new link.';
    } elseif (strlen($newPass) < 8) {
        $error = 'New password must be at least 8 characters long.';
    } elseif ($newPass !== $confirmPass) {
        $error = 'Passwords do not match.';
    } else {
        $hashed = password_hash($newPass, PASSWORD_DEFAULT);
        $db->execute(
            'UPDATE users SET password = ?, reset_token = NULL, token_expiry = NULL WHERE uuid = ?',
            'ss',
            [$hashed, $matchedUser['uuid']]
        );
        (new DailyLogger())->info('Password reset completed for user [' . $matchedUser['uuid'] . ']');
        $success = 'Your password has been updated. You can now sign in with your new password.';
        $tokenValid = false;
    }
}

$db->close();

$pageTitle = 'Set New Password';
require __DIR__ . '/../include/auth_head.php';
?>
    <main class="auth-card" aria-labelledby="setPassTitle">
      <div class="auth-card__brand">
        <img class="auth-card__logo" src="<?= e(asset_url('images/logo.jpg')) ?>" alt="Sonakshi Industries">
        <h1 class="auth-card__title" id="setPassTitle">Choose a new password</h1>
        <p class="auth-card__subtitle">Use at least 8 characters for strong account protection.</p>
      </div>

      <?php if ($error !== ''): ?>
        <div class="alert alert--error" role="alert">
          <?= icon_svg('alert-circle', 'icon') ?>
          <span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <?php if ($success !== ''): ?>
        <div class="alert alert--success" role="status">
          <?= icon_svg('check-circle', 'icon') ?>
          <span><?= e($success) ?></span>
        </div>
        <a href="<?= e(ADMIN_URL) ?>login.php" class="btn btn--primary btn--lg btn--full">Sign In Now</a>
      <?php elseif (!$tokenValid): ?>
        <div class="alert alert--warning" role="alert">
          <?= icon_svg('alert-circle', 'icon') ?>
          <span>This reset link is invalid or has expired.</span>
        </div>
        <a href="<?= e(ADMIN_URL) ?>reset-password.php" class="btn btn--primary btn--lg btn--full">Request New Reset Link</a>
      <?php else: ?>
        <form action="<?= e(ADMIN_URL) ?>reset-the-password.php" method="POST" class="form-stack" data-validate>
          <?= csrf_field() ?>
          <input type="hidden" name="token" value="<?= e($token) ?>">

          <div class="form-group">
            <label class="form-label" for="password">New Password <span class="form-label__req">*</span></label>
            <div class="input-password">
              <input class="form-input" type="password" id="password" name="password" placeholder="Minimum 8 characters" autocomplete="new-password" minlength="8" required>
              <button type="button" class="input-password__toggle" data-password-toggle aria-label="Show password" aria-pressed="false">
                <span class="t-icon-swap" data-state="a">
                  <span data-icon="a"><?= icon_svg('eye', 'icon icon--sm') ?></span>
                  <span data-icon="b"><?= icon_svg('eye-off', 'icon icon--sm') ?></span>
                </span>
              </button>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="confirm_password">Confirm New Password <span class="form-label__req">*</span></label>
            <div class="input-password">
              <input class="form-input" type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter new password" autocomplete="new-password" minlength="8" required>
              <button type="button" class="input-password__toggle" data-password-toggle aria-label="Show password" aria-pressed="false">
                <span class="t-icon-swap" data-state="a">
                  <span data-icon="a"><?= icon_svg('eye', 'icon icon--sm') ?></span>
                  <span data-icon="b"><?= icon_svg('eye-off', 'icon icon--sm') ?></span>
                </span>
              </button>
            </div>
          </div>

          <button type="submit" name="reset" value="1" class="btn btn--primary btn--lg btn--full">Update Password</button>
        </form>
      <?php endif; ?>

      <div class="auth-card__links">
        <span><a href="<?= e(ADMIN_URL) ?>login.php">Sign in</a> &middot; <a href="<?= e(ADMIN_URL) ?>reset-password.php">Request new link</a></span>
      </div>
    </main>
<?php require __DIR__ . '/../include/auth_footer.php'; ?>
