<?php
require_once __DIR__ . '/../common/constants.php';
require_once __DIR__ . '/../include/security.php';
require_once __DIR__ . '/../include/class.dbconnection.php';
require_once __DIR__ . '/../include/apputils.php';
require_once __DIR__ . '/../include/DailyLogger.php';

boot_session();
require_login();

$db = new Database();
$userId = (int) $_SESSION['id'];
$error = '';

if (is_post() && isset($_POST['update'])) {
    require_csrf(ADMIN_URL . 'profile.php');

    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $newPassword = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    if ($username === '' || mb_strlen($username) < 2) {
        $error = 'Name must be at least 2 characters long.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($newPassword !== '' && strlen($newPassword) < 8) {
        $error = 'New password must be at least 8 characters long.';
    } elseif ($newPassword !== '' && $newPassword !== $confirmPassword) {
        $error = 'New password and confirmation do not match.';
    } else {
        $duplicate = $db->fetchOne(
            'SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1',
            'si',
            [$email, $userId]
        );
        if ($duplicate !== null) {
            $error = 'Another account already uses that email address.';
        } else {
            if ($newPassword !== '') {
                $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                $db->execute(
                    'UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?',
                    'sssi',
                    [$username, $email, $hash, $userId]
                );
            } else {
                $db->execute(
                    'UPDATE users SET username = ?, email = ? WHERE id = ?',
                    'ssi',
                    [$username, $email, $userId]
                );
            }

            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            (new DailyLogger())->info('Profile updated by user [' . $_SESSION['user_uuid'] . ']');
            $db->close();
            flash_set('success', 'Your profile has been updated.');
            redirect_to(ADMIN_URL . 'profile.php');
        }
    }
}

$user = $db->fetchOne('SELECT id, username, email, role FROM users WHERE id = ? LIMIT 1', 'i', [$userId]);
$db->close();

if ($user === null) {
    redirect_to(ADMIN_URL . 'logout.php');
}

$backUrl = ($user['role'] !== ROLE_USER) ? ADMIN_URL . 'drawing-number.php' : BASE_URL;
$pageTitle = 'Account Profile';
require __DIR__ . '/../include/auth_head.php';
?>
    <main class="auth-card" aria-labelledby="profileTitle">
      <div class="auth-card__brand">
        <img class="auth-card__logo" src="<?= e(asset_url('images/logo.jpg')) ?>" alt="Sonakshi Industries">
        <h1 class="auth-card__title" id="profileTitle">Account Profile</h1>
        <p class="auth-card__subtitle">Update your contact details or change your password.</p>
      </div>

      <?php if ($error !== ''): ?>
        <div class="alert alert--error" role="alert">
          <?= icon_svg('alert-circle', 'icon') ?>
          <span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form action="<?= e(ADMIN_URL) ?>profile.php" method="POST" class="form-stack" data-validate>
        <?= csrf_field() ?>

        <div class="form-group">
          <label class="form-label" for="username">Full Name <span class="form-label__req">*</span></label>
          <input class="form-input" type="text" id="username" name="username" value="<?= e($user['username']) ?>" minlength="2" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="email">Email Address <span class="form-label__req">*</span></label>
          <input class="form-input" type="email" id="email" name="email" value="<?= e($user['email']) ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="password">New Password</label>
          <div class="input-password">
            <input class="form-input" type="password" id="password" name="password" placeholder="Leave blank to keep current password" autocomplete="new-password">
            <button type="button" class="input-password__toggle" data-password-toggle aria-label="Show password" aria-pressed="false">
              <span class="t-icon-swap" data-state="a">
                <span data-icon="a"><?= icon_svg('eye', 'icon icon--sm') ?></span>
                <span data-icon="b"><?= icon_svg('eye-off', 'icon icon--sm') ?></span>
              </span>
            </button>
          </div>
          <span class="form-hint">Minimum 8 characters. Leave blank if you do not want to change it.</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="confirm_password">Confirm New Password</label>
          <input class="form-input" type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter new password" autocomplete="new-password">
        </div>

        <div class="flex gap-2">
          <a href="<?= e($backUrl) ?>" class="btn btn--secondary btn--lg">Cancel</a>
          <button type="submit" name="update" value="1" class="btn btn--primary btn--lg" style="flex:1;">Save Changes</button>
        </div>
      </form>
    </main>
<?php require __DIR__ . '/../include/auth_footer.php'; ?>
