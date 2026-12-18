<?php
require_once __DIR__ . '/../common/constants.php';
require_once __DIR__ . '/../include/security.php';
require_once __DIR__ . '/../include/class.dbconnection.php';
require_once __DIR__ . '/../include/apputils.php';
require_once __DIR__ . '/../include/DailyLogger.php';
require_once __DIR__ . '/../include/EmailSender.php';

boot_session();

$error = '';
$sentMessage = '';

if (isset($_GET['mailSent']) && $_GET['mailSent'] === 'true') {
    $sentMessage = 'If an account matches that email address, a password reset link has been sent (valid for 1 hour).';
}

if (is_post() && isset($_POST['reset'])) {
    require_csrf(ADMIN_URL . 'reset-password.php');

    $email = trim((string) ($_POST['email'] ?? ''));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $db = new Database();
        $user = $db->fetchOne(
            'SELECT uuid, username, email FROM users WHERE email = ? AND delete_status = 1 LIMIT 1',
            's',
            [$email]
        );

        if ($user !== null) {
            $token = bin2hex(random_bytes(32));
            $db->execute(
                'UPDATE users SET reset_token = ?, token_expiry = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE uuid = ?',
                'ss',
                [$token, $user['uuid']]
            );

            $resetLink = ADMIN_URL . 'reset-the-password.php?token=' . rawurlencode($token);
            $emailBody = "Hi {$user['username']},\n\n"
                . "Please click the link below to reset your password (expires in 1 hour):\n"
                . "{$resetLink}\n\n"
                . "If you did not request this reset, you can safely ignore this email.\n\n"
                . "Thanks,\nSonakshi Industries";

            $sender = new EmailSender($user['email'], 'Password Reset — Sonakshi Industries', $emailBody, _EMAIL_HEADER);
            $sender->send();
            (new DailyLogger())->info('Password reset link requested for user [' . $user['uuid'] . ']');
        }

        $db->close();
        redirect_to(ADMIN_URL . 'reset-password.php?mailSent=true');
    }
}

$pageTitle = 'Reset Password';
require __DIR__ . '/../include/auth_head.php';
?>
    <main class="auth-card" aria-labelledby="resetTitle">
      <div class="auth-card__brand">
        <img class="auth-card__logo" src="<?= e(asset_url('images/logo.jpg')) ?>" alt="Sonakshi Industries">
        <h1 class="auth-card__title" id="resetTitle">Reset your password</h1>
        <p class="auth-card__subtitle">Enter your registered email and we'll send a reset link.</p>
      </div>

      <?php if ($error !== ''): ?>
        <div class="alert alert--error" role="alert">
          <?= icon_svg('alert-circle', 'icon') ?>
          <span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <?php if ($sentMessage !== ''): ?>
        <div class="alert alert--info" role="status">
          <?= icon_svg('info', 'icon') ?>
          <span><?= e($sentMessage) ?></span>
        </div>
        <a href="<?= e(ADMIN_URL) ?>login.php" class="btn btn--secondary btn--lg btn--full">Return to Sign In</a>
      <?php else: ?>
        <form action="<?= e(ADMIN_URL) ?>reset-password.php" method="POST" class="form-stack" data-validate>
          <?= csrf_field() ?>

          <div class="form-group">
            <label class="form-label" for="email">Registered Email <span class="form-label__req">*</span></label>
            <input class="form-input" type="email" id="email" name="email" placeholder="name@sonakshi-industries.com" autocomplete="email" required>
          </div>

          <button type="submit" name="reset" value="1" class="btn btn--primary btn--lg btn--full">Send Reset Link</button>
        </form>
      <?php endif; ?>

      <div class="auth-card__links">
        <span>Remembered your password? <a href="<?= e(ADMIN_URL) ?>login.php">Sign in</a></span>
      </div>
    </main>
<?php require __DIR__ . '/../include/auth_footer.php'; ?>
