<?php
require_once __DIR__ . '/../common/constants.php';
require_once __DIR__ . '/../include/security.php';
require_once __DIR__ . '/../include/class.dbconnection.php';
require_once __DIR__ . '/../include/apputils.php';
require_once __DIR__ . '/../include/DailyLogger.php';

boot_session();

if (is_logged_in()) {
    redirect_to(($_SESSION['role'] ?? ROLE_USER) !== ROLE_USER ? ADMIN_URL : BASE_URL);
}

$error = '';
$emailValue = '';

if (is_post() && isset($_POST['login'])) {
    require_csrf(ADMIN_URL . 'login.php');

    $emailValue = trim((string) ($_POST['email'] ?? ''));
    $pass = (string) ($_POST['password'] ?? '');

    if ($emailValue === '' || !filter_var($emailValue, FILTER_VALIDATE_EMAIL) || $pass === '') {
        $error = 'Please enter a valid email address and password.';
    } else {
        $db = new Database();
        $user = $db->fetchOne(
            'SELECT id, uuid, username, email, password, role, status, delete_status FROM users WHERE email = ? LIMIT 1',
            's',
            [$emailValue]
        );
        $db->close();

        $isActive = $user !== null && (int) ($user['status'] ?? 0) === 1 && (int) ($user['delete_status'] ?? 1) === 1;
        if ($isActive && password_verify($pass, (string) $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['id'] = (int) $user['id'];
            $_SESSION['user_uuid'] = (string) $user['uuid'];
            $_SESSION['username'] = (string) $user['username'];
            $_SESSION['role'] = (string) $user['role'];
            $_SESSION['email'] = (string) $user['email'];

            (new DailyLogger())->info('User logged in: ' . $user['username'] . ' [' . $user['uuid'] . ']');
            flash_set('success', 'Welcome back, ' . $user['username'] . '.');

            if ($user['role'] === ROLE_ADMIN) {
                redirect_to(ADMIN_URL . 'index.php');
            }
            if ($user['role'] !== ROLE_USER) {
                redirect_to(ADMIN_URL . 'drawing-number.php');
            }
            redirect_to(BASE_URL);
        }

        if ($user !== null && (int) ($user['status'] ?? 0) === 0 && password_verify($pass, (string) $user['password'])) {
            $error = 'Your account is pending administrator approval. Please check back once enabled.';
        } else {
            $error = 'Invalid email address or password.';
        }
    }
}

$pageTitle = 'Sign In';
require __DIR__ . '/../include/auth_head.php';
?>
    <main class="auth-card" aria-labelledby="loginTitle">
      <div class="auth-card__brand">
        <img class="auth-card__logo" src="<?= e(asset_url('images/logo.jpg')) ?>" alt="Sonakshi Industries">
        <h1 class="auth-card__title" id="loginTitle">Sign in to Engineering Portal</h1>
        <p class="auth-card__subtitle">Manage drawing numbers, PDF revisions, and approvals.</p>
      </div>

      <?php if ($error !== ''): ?>
        <div class="alert alert--error" role="alert">
          <?= icon_svg('alert-circle', 'icon') ?>
          <span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form action="<?= e(ADMIN_URL) ?>login.php" method="POST" class="form-stack" data-validate>
        <?= csrf_field() ?>

        <div class="form-group">
          <label class="form-label" for="email">Email Address <span class="form-label__req">*</span></label>
          <input class="form-input" type="email" id="email" name="email" value="<?= e($emailValue) ?>" placeholder="name@sonakshi-industries.com" autocomplete="email" required>
        </div>

        <div class="form-group">
          <div class="flex items-center justify-between">
            <label class="form-label" for="password">Password <span class="form-label__req">*</span></label>
            <a class="text-xs" href="<?= e(ADMIN_URL) ?>reset-password.php">Forgot password?</a>
          </div>
          <div class="input-password">
            <input class="form-input" type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
            <button type="button" class="input-password__toggle" data-password-toggle aria-label="Show password" aria-pressed="false">
              <span class="t-icon-swap" data-state="a">
                <span data-icon="a"><?= icon_svg('eye', 'icon icon--sm') ?></span>
                <span data-icon="b"><?= icon_svg('eye-off', 'icon icon--sm') ?></span>
              </span>
            </button>
          </div>
        </div>

        <button type="submit" name="login" value="1" class="btn btn--primary btn--lg btn--full">
          <span>Sign In</span>
        </button>
      </form>

      <div class="auth-card__links">
        <span>Need an account? <a href="<?= e(ADMIN_URL) ?>signup.php">Create account</a></span>
      </div>
    </main>
<?php require __DIR__ . '/../include/auth_footer.php'; ?>
