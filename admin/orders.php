<?php
include '../config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('location: signin.php');
    exit;
}

if (isset($_POST['confirm_order'])) {
    $id = $_POST['order_id'];
    $arrival_time = filter_var($_POST['arrival_time'], FILTER_SANITIZE_STRING);
    $update = $conn->prepare("UPDATE orders SET payment_status = 'confirmed', arrival_time = ? WHERE id = ?");
    $update->execute([$arrival_time, $id]);
    header('location: orders.php');
    exit;
}

if (isset($_GET['status'], $_GET['id'])) {
    $status = $_GET['status'];
    $id = $_GET['id'];
    if ($status === 'cancelled') {
        $update = $conn->prepare("UPDATE orders SET payment_status = 'cancelled' WHERE id = ?");
        $update->execute([$id]);
    }
    header('location: orders.php');
    exit;
}

$orders = $conn->prepare("
    SELECT orders.*, user.name AS user_name
    FROM orders
    JOIN user ON orders.user_id = user.id
    ORDER BY orders.id DESC
");
$orders->execute();
$hasOrders = $orders->rowCount() > 0;
?>

<!DOCTYPE html>
<html lang="en">
<?php include 'includes/head.php'; ?>
<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
        <?php include 'includes/sidebar.php'; ?>

        <div class="content">
            <div class="container mt-5">
                <h3 class="text-center mb-4"><i class="fa fa-clipboard-list me-2"></i> Orders</h3>
                <?php if (!$hasOrders): ?>
                    <div class="alert alert-info text-center p-5">
                        <h5>📭 No orders yet</h5>
                        <p>Orders will appear here once customers place them.</p>
                    </div>
                <?php else: ?>
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Order</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $orders->fetch(PDO::FETCH_ASSOC)) : ?>
                        <tr class="text-center">
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['user_name']) ?></td>
                            <td class="text-start"><?= nl2br(htmlspecialchars($row['total_products'])) ?></td>
                            <td><?= $row['total_price'] ?> TND</td>
                            <td>
                                <?php if ($row['payment_status'] == 'confirmed' || $row['payment_status'] == 'completed'): ?>
                                    <span class="badge bg-success">Confirmed</span>
                                    <div style="font-size: 0.85em; margin-top: 5px;">Arrival: <?= htmlspecialchars($row['arrival_time']) ?></div>
                                <?php elseif ($row['payment_status'] == 'cancelled'): ?>
                                    <span class="badge bg-danger">Cancelled</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['payment_status'] == 'pending'): ?>
                                    <button class="btn btn-success btn-sm" title="Confirm" data-bs-toggle="modal" data-bs-target="#confirmModal<?= $row['id'] ?>"><i class="fa fa-check"></i></button>
                                    <button class="btn btn-danger btn-sm" title="Cancel" data-bs-toggle="modal" data-bs-target="#cancelModal<?= $row['id'] ?>"><i class="fa fa-times"></i></button>
                                    
                                    <!-- Cancel Modal -->
                                    <div class="modal fade" id="cancelModal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Confirm Cancel</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body text-start">
                                                    Are you sure you want to cancel order <strong>#<?= $row['id'] ?></strong> by <strong><?= htmlspecialchars($row['user_name']) ?></strong>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <a href="orders.php?status=cancelled&id=<?= $row['id'] ?>" class="btn btn-danger">Yes, Cancel Order</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Confirm Modal -->
                                    <div class="modal fade" id="confirmModal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <form action="orders.php" method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Confirm Order & Set Arrival Time</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body text-start">
                                                        <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                                                        <div class="mb-3">
                                                            <label class="form-label">Estimated Time of Arrival</label>
                                                            <input type="text" class="form-control" name="arrival_time" placeholder="e.g. 30 mins, or 19:30" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" name="confirm_order" class="btn btn-success">Confirm Order</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <i class="fa fa-lock text-muted"></i>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>  
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>