<?php
include '../config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('location: signin.php');
    exit;
}

if (isset($_GET['action'], $_GET['id'])) {
    $action = $_GET['action'];
    $id = $_GET['id'];

    if ($action === 'approve') {
        $update = $conn->prepare("UPDATE reviews SET status = 'approved' WHERE id = ?");
        $update->execute([$id]);
    } elseif ($action === 'delete') {
        $delete = $conn->prepare("DELETE FROM reviews WHERE id = ?");
        $delete->execute([$id]);
    }

    header('location: reviews.php');
    exit;
}

$reviews = $conn->prepare("SELECT * FROM reviews ORDER BY id DESC");
$reviews->execute();
$hasReviews = $reviews->rowCount() > 0;
?>

<!DOCTYPE html>
<html lang="en">
<?php include 'includes/head.php'; ?>
<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
        <?php include 'includes/sidebar.php'; ?>

        <div class="content">
            <div class="container mt-5">
                <h3 class="text-center mb-4"><i class="fa fa-star me-2"></i> User Reviews</h3>
                <?php if (!$hasReviews): ?>
                    <div class="alert alert-info text-center p-5">
                        <h5>📭 No reviews yet</h5>
                        <p>Reviews will appear here once customers submit them.</p>
                    </div>
                <?php else: ?>
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Rating</th>
                            <th>Comment</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $reviews->fetch(PDO::FETCH_ASSOC)) : ?>
                        <tr class="text-center">
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= $row['rating'] ?> / 5</td>
                            <td class="text-start"><?= nl2br(htmlspecialchars($row['comment'])) ?></td>
                            <td>
                                <?php if ($row['status'] == 'approved'): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'pending'): ?>
                                    <a href="reviews.php?action=approve&id=<?= $row['id'] ?>" class="btn btn-success btn-sm" title="Approve"><i class="fa fa-check"></i> Approve</a>
                                <?php endif; ?>
                                <button class="btn btn-danger btn-sm" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteReviewModal<?= $row['id'] ?>"><i class="fa fa-trash"></i> Delete</button>
                                
                                <!-- Delete Modal -->
                                <div class="modal fade" id="deleteReviewModal<?= $row['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Confirm Delete</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                Are you sure you want to delete this review by <strong><?= htmlspecialchars($row['name']) ?></strong>?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <a href="reviews.php?action=delete&id=<?= $row['id'] ?>" class="btn btn-danger">Yes, Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
