<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-light navbar-light">
        <a href="index.php" class="navbar-brand mx-4 mb-3">
            <h3 class="text-primary"><i class="fa fa-hashtag me-2"></i>DASHADMIN</h3>
        </a>
        <div class="navbar-nav w-100">
            <a href="index.php" class="nav-item nav-link <?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : '' ?>">
                <i class="fa fa-utensils me-2"></i>MENU
            </a>
            <a href="orders.php" class="nav-item nav-link <?= (basename($_SERVER['PHP_SELF']) == 'orders.php') ? 'active' : '' ?>">
                <i class="fa fa-table me-2"></i>Orders
            </a>
            <a href="admin.php" class="nav-item nav-link <?= (basename($_SERVER['PHP_SELF']) == 'admin.php') ? 'active' : '' ?>">
                <i class="fa fa-user-cog me-2"></i>Settings
            </a>
            <a href="chart.php" class="nav-item nav-link <?= (basename($_SERVER['PHP_SELF']) == 'chart.php') ? 'active' : '' ?>">
                <i class="fa fa-chart-bar me-2"></i>Charts
            </a>
            <a href="reviews.php" class="nav-item nav-link <?= (basename($_SERVER['PHP_SELF']) == 'reviews.php') ? 'active' : '' ?>">
                <i class="fa fa-star me-2"></i>Reviews
            </a>
        </div>
    </nav>
</div>
