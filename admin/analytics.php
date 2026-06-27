<?php
/**
 * التحليلات والتقارير
 */

session_start();
if (!isset($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

// Get all data for charts
$neighborhoods = getAllQualityIndexes();

// Calculate averages
$avgReports = array_sum(array_column($neighborhoods, 'reports_score')) / count($neighborhoods);
$avgParks = array_sum(array_column($neighborhoods, 'parks_score')) / count($neighborhoods);
$avgInfra = array_sum(array_column($neighborhoods, 'infrastructure_score')) / count($neighborhoods);

// Get reports by status
$stmt = $pdo->query("
    SELECT status, COUNT(*) as count
    FROM reports
    GROUP BY status
");
$reportsByStatus = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Get reports by type
$stmt = $pdo->query("
    SELECT report_type, COUNT(*) as count
    FROM reports
    GROUP BY report_type
    ORDER BY count DESC
");
$reportsByType = $stmt->fetchAll();

$pageTitle = 'التحليلات والتقارير';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="d-flex">
         <nav class="sidebar bg-dark text-white" id="sidebar">
            <div class="sidebar-header p-3 border-bottom border-secondary">
                <a href="../../index.php" class="d-flex align-items-center text-white text-decoration-none">
                    <i class="fas fa-chart-line me-2 fs-4"></i>
                    <span class="fs-5 fw-bold">مؤشر جودة الحياة</span>
                </a>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="dashboard.php" class="nav-link"><i class="fas fa-home me-2"></i>لوحة التحكم</a></li>
                <li class="nav-item"><a href="neighborhoods/index.php" class="nav-link"><i class="fas fa-building me-2"></i>إدارة الأحياء</a></li>
                <li class="nav-item"><a href="reports/index.php" class="nav-link"><i class="fas fa-file-alt me-2"></i>إدارة البلاغات</a></li>
                <li class="nav-item"><a href="parks/index.php" class="nav-link"><i class="fas fa-tree me-2"></i>إدارة الحدائق</a></li>
                <li class="nav-item"><a href="infrastructure/index.php" class="nav-link"><i class="fas fa-lightbulb me-2"></i>البنية التحتية</a></li>
                <li class="nav-item"><a href="analytics.php" class="nav-link active"><i class="fas fa-chart-bar me-2"></i>التحليلات</a></li>
                <li class="nav-item"><a href="settings.php" class="nav-link"><i class="fas fa-cog me-2"></i>الإعدادات</a></li>
                 <li class="nav-item mt-3">
                    <a href="../index.php" class="nav-link" target="_blank">
                        <i class="fas fa-external-link-alt me-2"></i>
                        عرض الموقع
                    </a>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                        <i class="fas fa-sign-out-alt me-2"></i>
                        تسجيل الخروج
                    </a>
                </li>
            </ul>
        </nav>

        <div class="flex-grow-1 main-content">
            <header class="bg-white shadow-sm py-3 px-4">
                <h4 class="mb-0"><?php echo $pageTitle; ?></h4>
            </header>

            <main class="p-4">
                <!-- Average Scores -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-file-alt fa-2x text-success mb-3"></i>
                                <h3><?php echo number_format($avgReports, 1); ?></h3>
                                <p class="text-muted mb-0">متوسط مؤشر البلاغات</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-tree fa-2x text-warning mb-3"></i>
                                <h3><?php echo number_format($avgParks, 1); ?></h3>
                                <p class="text-muted mb-0">متوسط مؤشر الحدائق</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-lightbulb fa-2x text-primary mb-3"></i>
                                <h3><?php echo number_format($avgInfra, 1); ?></h3>
                                <p class="text-muted mb-0">متوسط مؤشر البنية التحتية</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header"><h5 class="mb-0">مقارنة الأحياء</h5></div>
                            <div class="card-body">
                                <canvas id="comparisonChart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header"><h5 class="mb-0">توزيع البلاغات حسب الحالة</h5></div>
                            <div class="card-body">
                                <canvas id="statusChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Comparison Chart
        new Chart(document.getElementById('comparisonChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($neighborhoods, 'name')); ?>,
                datasets: [
                    { label: 'البلاغات', data: <?php echo json_encode(array_column($neighborhoods, 'reports_score')); ?>, backgroundColor: '#22c55e' },
                    { label: 'الحدائق', data: <?php echo json_encode(array_column($neighborhoods, 'parks_score')); ?>, backgroundColor: '#eab308' },
                    { label: 'البنية التحتية', data: <?php echo json_encode(array_column($neighborhoods, 'infrastructure_score')); ?>, backgroundColor: '#2563eb' }
                ]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true, max: 100 } }
            }
        });

        // Status Chart
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['معلق', 'قيد التنفيذ', 'منجز'],
                datasets: [{
                    data: [
                        <?php echo $reportsByStatus['pending'] ?? 0; ?>,
                        <?php echo $reportsByStatus['in_progress'] ?? 0; ?>,
                        <?php echo $reportsByStatus['completed'] ?? 0; ?>
                    ],
                    backgroundColor: ['#ef4444', '#f97316', '#22c55e']
                }]
            },
            options: {
    responsive: true,
    maintainAspectRatio: false
}
        });
    });
    </script>
</body>
</html>
