<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: signin.php');
    exit;
}

$stmt = $conn->prepare("SELECT COUNT(*) FROM user");
$stmt->execute();
$total_users = (int)$stmt->fetchColumn();

$stmt = $conn->prepare("SELECT IFNULL(SUM(total_price),0) FROM orders WHERE placed_on = CURDATE()");
$stmt->execute();
$today_income = (float)$stmt->fetchColumn();

$stmt = $conn->prepare("SELECT IFNULL(SUM(total_price),0) FROM orders WHERE MONTH(placed_on) = MONTH(CURDATE()) AND YEAR(placed_on) = YEAR(CURDATE())");
$stmt->execute();
$month_income = (float)$stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM orders");
$stmt->execute();
$total_orders = (int)$stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<?php include 'includes/head.php'; ?>
<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
        <?php include 'includes/sidebar.php'; ?>

        <div class="content">
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-2">Total Users</h6>
                            <h2><?= $total_users ?></h2>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-2">Today Income</h6>
                            <h2><?= $today_income ?>  DNT</h2>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-2">Month Income</h6>
                            <h2><?= $month_income ?>  DNT</h2>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-2">Total Orders</h6>
                            <h2><?= $total_orders ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-12 col-xl-6">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-4">Daily Income (Last 7 Days)</h6>
                            <canvas id="dailyIncomeChart"></canvas>
                        </div>
                    </div>
                    <div class="col-sm-12 col-xl-6">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-4">Monthly Income (Last 12 Months)</h6>
                            <canvas id="monthlyIncomeChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/js/main.js"></script>

    <!-- Custom JS for Charts -->
    <script>
        const dailyCtx = document.getElementById('dailyIncomeChart').getContext('2d');
        const dailyIncomeChart = new Chart(dailyCtx, {
            type: 'line',
            data: {
                labels: [
                    <?php
                        $stmt = $conn->prepare("SELECT placed_on, SUM(total_price) as total FROM orders GROUP BY placed_on ORDER BY placed_on DESC LIMIT 7");
                        $stmt->execute();
                        $days = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        $days = array_reverse($days);
                        foreach($days as $day){
                            echo "'".$day['placed_on']."',";
                        }
                    ?>
                ],
                datasets: [{
                    label: 'Income',
                    data: [
                        <?php
                            foreach($days as $day){
                                echo $day['total'].",";
                            }
                        ?>
                    ],
                    borderColor: 'rgba(54, 162, 235, 1)',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true
            }
        });

        const monthlyCtx = document.getElementById('monthlyIncomeChart').getContext('2d');
        const monthlyIncomeChart = new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: [
                    <?php
                        $stmt = $conn->prepare("SELECT MONTH(placed_on) AS month, SUM(total_price) AS total FROM orders GROUP BY MONTH(placed_on) ORDER BY month DESC LIMIT 12");
                        $stmt->execute();
                        $months = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        $months = array_reverse($months);
                        foreach($months as $m){
                            echo "'".date("F", mktime(0,0,0,$m['month'],10))."',";
                        }
                    ?>
                ],
                datasets: [{
                    label: 'Income',
                    data: [
                        <?php
                            foreach($months as $m){
                                echo $m['total'].",";
                            }
                        ?>
                    ],
                    backgroundColor: 'rgba(255, 99, 132, 0.6)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true
            }
        });
    </script>
</body>
</html>
