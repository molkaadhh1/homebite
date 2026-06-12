<?php
include '../config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: signin.php');
    exit;
}

$admin_id = $_SESSION['admin_id'];
$message = [];

if (isset($_POST['update_password'])) {
    $old_pass = sha1($_POST['old_pass']);
    $new_pass = $_POST['new_pass'];
    $confirm_pass = $_POST['confirm_pass'];

    $select_admin = $conn->prepare("SELECT password FROM admin WHERE id = ?");
    $select_admin->execute([$admin_id]);
    $admin = $select_admin->fetch(PDO::FETCH_ASSOC);

    if ($old_pass != $admin['password']) {
        $message[] = "Old password is incorrect!";
    } elseif ($new_pass !== $confirm_pass) {
        $message[] = "New passwords do not match!";
    } elseif (strlen($new_pass) < 6) {
        $message[] = "Password must be at least 6 characters!";
    } else {
        $hashed_new_pass = sha1($new_pass);
        $update_pass = $conn->prepare("UPDATE admin SET password = ? WHERE id = ?");
        $update_pass->execute([$hashed_new_pass, $admin_id]);
        $message[] = "Password updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<?php include 'includes/head.php'; ?>
<body>
<div class="container-xxl position-relative bg-white d-flex p-0">

    <?php include 'includes/sidebar.php'; ?>

    <div class="content">
        <div class="container-fluid pt-4 px-4">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="bg-light rounded h-100 p-4 shadow">
                        <h4 class="mb-4 text-center">Change Admin Password</h4>

                        <?php if (!empty($message)): ?>
                            <?php foreach ($message as $msg): ?>
                                <div class="alert alert-info"><?= $msg ?></div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Old Password</label>
                                <input type="password" name="old_pass" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="new_pass" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="confirm_pass" class="form-control" required>
                            </div>
                            <button type="submit" name="update_password" class="btn btn-primary w-100">
                                Update Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
