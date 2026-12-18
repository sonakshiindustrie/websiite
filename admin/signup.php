<?php
require_once __DIR__ . '/../common/constants.php';
require_once __DIR__ . '/../include/security.php';
require_once __DIR__ . '/../include/class.dbconnection.php';
require_once __DIR__ . '/../include/apputils.php';
require_once __DIR__ . '/../include/DailyLogger.php';

boot_session();

$error = '';
$success = '';
$usernameVal = '';
$emailVal = '';

if (is_post() && isset($_POST['register'])) {
    require_csrf(ADMIN_URL . 'signup.php');

    $usernameVal = trim((string) ($_POST['username'] ?? ''));
    $emailVal = trim((string) ($_POST['email'] ?? ''));
    $pass = (string) ($_POST['password'] ?? '');
    $cpass = (string) ($_POST['cpass'] ?? '');

    if ($usernameVal === '' || mb_strlen($usernameVal) < 2) {
        $error = 'Please enter your name (at least 2 characters).';
    } elseif (!filter_var($emailVal, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($pass) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($pass !== $cpass) {
        $error = 'Passwords do not match.';
    } else {
        $db = new Database();
        $existing = $db->fetchOne('SELECT id FROM users WHERE email = ? LIMIT 1', 's', [$emailVal]);
        if ($existing !== null) {
            $error = 'An account with this email address already exists.';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $userUuid = generateUuidBasedOnTimestamp();
            $status = 0;
            $deleteStatus = 1;
            $role = ROLE_USER;

            $db->execute(
                'INSERT INTO users (uuid, username, email, password, status, role, delete_status) VALUES (?, ?, ?, ?, ?, ?, ?)',
                'ssssisi',
                [$userUuid, $usernameVal, $emailVal, $hash, $status, $role, $deleteStatus]
            );

            (new DailyLogger())->info('New user registered: ' . $usernameVal . ' [' . $userUuid . ']');
            $success = 'Account created successfully! An administrator must enable your account and assign your role before you can sign in.';
            $usernameVal = '';
            $emailVal = '';
        }
        $db->close();
    }
}

$pageTitle = 'Create Account';
require __DIR__ . '/../include/auth_head.php';
?>
    <main class="auth-card" aria-labelledby="signupTitle">
      <div class="auth-card__brand">
        <img class="auth-card__logo" src="<?= e(asset_url('images/logo.jpg')) ?>" alt="Sonakshi Industries">
        <h1 class="auth-card__title" id="signupTitle">Create an account</h1>
        <p class="auth-card__subtitle">Register for Sonakshi Industries portal access.</p>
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
        <a href="<?= e(ADMIN_URL) ?>login.php" class="btn btn--primary btn--lg btn--full">Go to Sign In</a>
      <?php else: ?>
        <form action="<?= e(ADMIN_URL) ?>signup.php" method="POST" class="form-stack" data-validate>
          <?= csrf_field() ?>

          <div class="form-group">
            <label class="form-label" for="username">Full Name <span class="form-label__req">*</span></label>
            <input class="form-input" type="text" id="username" name="username" value="<?= e($usernameVal) ?>" placeholder="Your full name" autocomplete="name" minlength="2" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="email">Email Address <span class="form-label__req">*</span></label>
            <input class="form-input" type="email" id="email" name="email" value="<?= e($emailVal) ?>" placeholder="name@sonakshi-industries.com" autocomplete="email" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="password">Password <span class="form-label__req">*</span></label>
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
            <label class="form-label" for="cpass">Confirm Password <span class="form-label__req">*</span></label>
            <div class="input-password">
              <input class="form-input" type="password" id="cpass" name="cpass" placeholder="Re-enter your password" autocomplete="new-password" minlength="8" required>
              <button type="button" class="input-password__toggle" data-password-toggle aria-label="Show password" aria-pressed="false">
                <span class="t-icon-swap" data-state="a">
                  <span data-icon="a"><?= icon_svg('eye', 'icon icon--sm') ?></span>
                  <span data-icon="b"><?= icon_svg('eye-off', 'icon icon--sm') ?></span>
                </span>
              </button>
            </div>
          </div>

          <button type="submit" name="register" value="1" class="btn btn--primary btn--lg btn--full">Create Account</button>
        </form>
      <?php endif; ?>

      <div class="auth-card__links">
        <span>Already have an account? <a href="<?= e(ADMIN_URL) ?>login.php">Sign in</a></span>
      </div>
    </main>
<?php require __DIR__ . '/../include/auth_footer.php'; ?>
