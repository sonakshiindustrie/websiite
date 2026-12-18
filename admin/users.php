<?php
require_once __DIR__ . '/../common/constants.php';
require_once __DIR__ . '/../include/security.php';
require_once __DIR__ . '/../include/class.dbconnection.php';
require_once __DIR__ . '/../include/apputils.php';
require_once __DIR__ . '/../include/DailyLogger.php';

boot_session();
require_admin();

$db = new Database();

/* Handle POST: Update User Role & Enabled Status */
if (is_post() && isset($_POST['userUpdate'])) {
    require_csrf(BASE_URL . 'admin/users.php');

    $uuid = trim((string) ($_POST['user_uuid'] ?? ''));
    $role = trim((string) ($_POST['role'] ?? ''));
    $status = isset($_POST['status']) ? 1 : 0;

    if ($uuid === '' || !in_array($role, ASSIGNABLE_ROLES, true)) {
        flash_set('error', 'Invalid user or role selection.');
        redirect_to(BASE_URL . 'admin/users.php');
    }

    if ($uuid === ($_SESSION['user_uuid'] ?? '')) {
        flash_set('warning', 'You cannot modify your own administrator account here.');
        redirect_to(BASE_URL . 'admin/users.php');
    }

    $affected = $db->execute(
        'UPDATE users SET status = ?, role = ? WHERE uuid = ? AND delete_status = 1',
        'iss',
        [$status, $role, $uuid]
    );
    $db->close();

    if ($affected >= 0) {
        (new DailyLogger())->info("User updated by {$_SESSION['username']}: role={$role}, status={$status} [{$uuid}]");
        flash_set('success', 'User role and status updated.');
    }
    redirect_to(BASE_URL . 'admin/users.php');
}

/* Handle POST: Soft Delete User (CSRF-protected; fixes undefined $user_uuid GET bug) */
if (is_post() && isset($_POST['userDelete'])) {
    require_csrf(BASE_URL . 'admin/users.php');

    $uuid = trim((string) ($_POST['user_uuid'] ?? ''));
    if ($uuid === '' || $uuid === ($_SESSION['user_uuid'] ?? '')) {
        flash_set('error', 'Cannot delete this account.');
        redirect_to(BASE_URL . 'admin/users.php');
    }

    $db->execute(
        'UPDATE users SET delete_status = 0, status = 0 WHERE uuid = ? AND role <> ?',
        'ss',
        [$uuid, ROLE_ADMIN]
    );
    $db->close();

    (new DailyLogger())->info("User soft-deleted by {$_SESSION['username']} [{$uuid}]");
    flash_set('success', 'User account removed.');
    redirect_to(BASE_URL . 'admin/users.php');
}

$users = $db->fetchAll(
    'SELECT id, uuid, username, email, role, status FROM users WHERE delete_status = 1 AND role <> ? ORDER BY username ASC',
    's',
    [ROLE_ADMIN]
);
$db->close();

$pageTitle = 'User Management';
$loadDataTables = true;
$breadcrumbs = [
    ['title' => 'Portal', 'url' => BASE_URL . 'admin/index.php'],
    ['title' => 'User Management', 'url' => '#'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>
  <?php require __DIR__ . '/includes/css.php'; ?>
</head>
<body>
  <?php require __DIR__ . '/includes/navbar.php'; ?>

  <div class="page-header">
    <div>
      <h1 class="page-header__title">User Management</h1>
      <p class="page-header__subtitle">Activate newly registered accounts, assign roles, or revoke portal access.</p>
    </div>
  </div>

  <section class="card">
    <div class="card__header">
      <div>
        <h2 class="card__title">Registered Users</h2>
        <p class="card__subtitle"><?= e((string) count($users)) ?> non-admin account(s)</p>
      </div>
    </div>

    <div class="card__body card__body--compact">
      <div class="table-wrap">
        <table id="userTable" class="data-table">
          <thead>
            <tr>
              <th>Full Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $user): ?>
              <?php
              $isEnabled = (int) $user['status'] === 1;
              $statusBadge = $isEnabled ? 'badge--approved' : 'badge--change';
              $statusText = $isEnabled ? 'ENABLED' : 'DISABLED';
              ?>
              <tr>
                <td><strong><?= e($user['username']) ?></strong></td>
                <td><?= e($user['email']) ?></td>
                <td><span class="badge badge--neutral"><?= e($user['role']) ?></span></td>
                <td><span class="badge <?= e($statusBadge) ?>"><?= e($statusText) ?></span></td>
                <td>
                  <div class="row-actions">
                    <button
                      type="button"
                      class="btn btn--secondary btn--sm"
                      data-dialog-open="editUserDialog"
                      data-fill-user-uuid="<?= e($user['uuid']) ?>"
                      data-fill-username="<?= e($user['username']) ?>"
                      data-fill-email="<?= e($user['email']) ?>"
                      data-fill-role="<?= e($user['role']) ?>"
                      data-fill-status="<?= $isEnabled ? '1' : '0' ?>"
                    >
                      <?= icon_svg('pencil', 'icon icon--sm') ?>
                      <span>Edit</span>
                    </button>

                    <button
                      type="button"
                      class="btn btn--danger-ghost btn--sm"
                      data-dialog-open="deleteUserDialog"
                      data-fill-user-uuid="<?= e($user['uuid']) ?>"
                      data-fill-username="<?= e($user['username']) ?>"
                    >
                      <?= icon_svg('trash', 'icon icon--sm') ?>
                      <span>Delete</span>
                    </button>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- Native <dialog>: Edit User Role & Status -->
  <dialog id="editUserDialog" class="modal-dialog" aria-labelledby="editUserTitle">
    <form action="<?= e(BASE_URL) ?>admin/users.php" method="POST" data-validate>
      <?= csrf_field() ?>
      <input type="hidden" name="user_uuid" data-slot="user-uuid" value="">

      <div class="modal-dialog__header">
        <h2 class="card__title" id="editUserTitle">Edit User Permissions</h2>
        <button type="button" class="btn btn--ghost btn--icon btn--sm" data-dialog-close aria-label="Close modal">
          <?= icon_svg('x', 'icon') ?>
        </button>
      </div>

      <div class="modal-dialog__body form-stack">
        <div class="form-group">
          <label class="form-label" for="edit_username">Full Name</label>
          <input class="form-input" type="text" id="edit_username" data-slot="username" disabled>
        </div>

        <div class="form-group">
          <label class="form-label" for="edit_email">Email Address</label>
          <input class="form-input" type="email" id="edit_email" data-slot="email" disabled>
        </div>

        <div class="form-group">
          <label class="form-label" for="edit_role">Role <span class="form-label__req">*</span></label>
          <select class="form-select" id="edit_role" name="role" data-slot="role" required>
            <?php foreach (ASSIGNABLE_ROLES as $assignableRole): ?>
              <option value="<?= e($assignableRole) ?>"><?= e($assignableRole) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <label class="switch-label" for="edit_status">
          <input class="switch-input" type="checkbox" role="switch" id="edit_status" name="status" value="on" data-slot="status">
          <span>Account Enabled (can sign in)</span>
        </label>
      </div>

      <div class="modal-dialog__footer">
        <button type="button" class="btn btn--secondary" data-dialog-close>Cancel</button>
        <button type="submit" name="userUpdate" value="1" class="btn btn--primary">Save Changes</button>
      </div>
    </form>
  </dialog>

  <!-- Native <dialog>: Confirm User Delete -->
  <dialog id="deleteUserDialog" class="modal-dialog" aria-labelledby="deleteUserTitle">
    <form action="<?= e(BASE_URL) ?>admin/users.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="user_uuid" data-slot="user-uuid" value="">

      <div class="modal-dialog__header">
        <h2 class="card__title" id="deleteUserTitle">Remove User Account</h2>
        <button type="button" class="btn btn--ghost btn--icon btn--sm" data-dialog-close aria-label="Close modal">
          <?= icon_svg('x', 'icon') ?>
        </button>
      </div>

      <div class="modal-dialog__body">
        <p class="text-secondary">
          Are you sure you want to remove <strong data-slot="username"></strong>? They will immediately lose portal access, while their historical drawing records remain intact.
        </p>
      </div>

      <div class="modal-dialog__footer">
        <button type="button" class="btn btn--secondary" data-dialog-close>Cancel</button>
        <button type="submit" name="userDelete" value="1" class="btn btn--danger">
          <?= icon_svg('trash', 'icon icon--sm') ?>
          <span>Remove User</span>
        </button>
      </div>
    </form>
  </dialog>

  <?php require __DIR__ . '/includes/footer.php'; ?>
  <?php require __DIR__ . '/includes/js.php'; ?>

  <script>
    $(function () {
      $('#userTable').DataTable({
        pageLength: 25,
        order: [[0, 'asc']],
        columnDefs: [{ orderable: false, targets: [4] }]
      });
    });
  </script>
</body>
</html>
