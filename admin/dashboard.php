<?php
/**
 * لوحة التحكم الرئيسية
 * نظام التصنيف الذكي لأحياء منطقة حائل
 */

session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

// تضمين الملفات المطلوبة
require_once '../includes/db.php';
require_once '../includes/functions.php';

// الحصول على الإحصائيات
$stats = getDashboardStats();

// الحصول على آخر الأحياء المضافة
$stmt = $pdo->query("
    SELECT n.*, qi.total_score
    FROM neighborhoods n
    LEFT JOIN quality_index qi ON n.id = qi.neighborhood_id
    ORDER BY qi.calculated_at DESC
    LIMIT 5
");
$recentNeighborhoods = $stmt->fetchAll();

// الحصول على آخر البلاغات
$stmt = $pdo->query("
    SELECT r.*, n.name as neighborhood_name
    FROM reports r
    JOIN neighborhoods n ON r.neighborhood_id = n.id
    ORDER BY r.created_at DESC
    LIMIT 5
");
$recentReports = $stmt->fetchAll();

// إحصائيات المؤشرات
$stmt = $pdo->query("
    SELECT
        COUNT(CASE WHEN total_score >= 80 THEN 1 END) as excellent,
        COUNT(CASE WHEN total_score >= 60 AND total_score < 80 THEN 1 END) as good,
        COUNT(CASE WHEN total_score >= 40 AND total_score < 60 THEN 1 END) as medium,
        COUNT(CASE WHEN total_score < 40 THEN 1 END) as needs_improvement
    FROM quality_index
");
$indexStats = $stmt->fetch();

$pageTitle = 'لوحة التحكم';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - نظام مؤشر جودة الحياة</title>

    <!-- Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">

</head>
<body>
    <div class="d-flex">
        <!-- شريط جانبي -->
        <nav class="sidebar bg-dark text-white" id="sidebar">
            <div class="sidebar-header p-3 border-bottom border-secondary">
                <a href="../index.php" class="d-flex align-items-center text-white text-decoration-none">
                    <i class="fas fa-chart-line me-2 fs-4"></i>
                    <span class="fs-5 fw-bold">مؤشر جودة الحياة</span>
                </a>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link active">
                        <i class="fas fa-home me-2"></i>
                        لوحة التحكم
                    </a>
                </li>
                <li class="nav-item">
                    <a href="neighborhoods/index.php" class="nav-link">
                        <i class="fas fa-building me-2"></i>
                        إدارة الأحياء
                    </a>
                </li>
                <li class="nav-item">
                    <a href="reports/index.php" class="nav-link">
                        <i class="fas fa-file-alt me-2"></i>
                        إدارة البلاغات
                    </a>
                </li>
                <li class="nav-item">
                    <a href="parks/index.php" class="nav-link">
                        <i class="fas fa-tree me-2"></i>
                        إدارة الحدائق
                    </a>
                </li>
                <li class="nav-item">
                    <a href="infrastructure/index.php" class="nav-link">
                        <i class="fas fa-lightbulb me-2"></i>
                        البنية التحتية
                    </a>
                </li>
                <li class="nav-item">
                    <a href="analytics.php" class="nav-link">
                        <i class="fas fa-chart-bar me-2"></i>
                        التحليلات
                    </a>
                </li>
                <li class="nav-item">
                    <a href="settings.php" class="nav-link">
                        <i class="fas fa-cog me-2"></i>
                        الإعدادات
                    </a>
                </li>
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

        <!-- المحتوى الرئيسي -->
        <div class="flex-grow-1 main-content">
            <!-- رأس الصفحة -->
            <header class="bg-white shadow-sm py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <button class="btn btn-link d-lg-none" id="toggleSidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h4 class="mb-0 d-none d-lg-inline">لوحة التحكم</h4>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-muted">
                        <i class="fas fa-user me-1"></i>
                        <?php echo $_SESSION['full_name']; ?>
                    </span>
                    <span class="badge bg-primary"><?php echo $_SESSION['user_role'] === 'admin' ? 'مدير' : 'محرر'; ?></span>
                </div>
            </header>

            <!-- المحتوى -->
            <main class="p-4">
                <!-- رسائل -->
                <?php if ($msg = getSuccessMessage()): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($msg = getErrorMessage()): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- بطاقات الإحصائيات -->
                <div class="row g-4 mb-4">
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1">عدد الأحياء</p>
                                        <h3 class="mb-0"><?php echo $stats['neighborhoods']; ?></h3>
                                    </div>
                                    <div class="stat-icon bg-primary bg-opacity-10">
                                        <i class="fas fa-building text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1">إجمالي البلاغات</p>
                                        <h3 class="mb-0"><?php echo $stats['reports']; ?></h3>
                                    </div>
                                    <div class="stat-icon bg-warning bg-opacity-10">
                                        <i class="fas fa-file-alt text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1">البلاغات المعلقة</p>
                                        <h3 class="mb-0"><?php echo $stats['pending_reports']; ?></h3>
                                    </div>
                                    <div class="stat-icon bg-danger bg-opacity-10">
                                        <i class="fas fa-clock text-danger"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1">متوسط المؤشر</p>
                                        <h3 class="mb-0"><?php echo $stats['avg_score']; ?></h3>
                                    </div>
                                    <div class="stat-icon bg-success bg-opacity-10">
                                        <i class="fas fa-chart-line text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- توزيع المؤشرات -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white py-3">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-pie me-2 text-primary"></i>
                                    توزيع المؤشرات
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center g-3">
                                    <div class="col-6 col-md-3">
                                        <div class="p-3 bg-excellent rounded">
                                            <h4 class="mb-0 text-success"><?php echo $indexStats['excellent']; ?></h4>
                                            <small>ممتاز</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="p-3 bg-good rounded">
                                            <h4 class="mb-0 text-warning"><?php echo $indexStats['good']; ?></h4>
                                            <small>جيد</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="p-3 bg-medium rounded">
                                            <h4 class="mb-0" style="color: #f97316;"><?php echo $indexStats['medium']; ?></h4>
                                            <small>متوسط</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="p-3 bg-needs-improvement rounded">
                                            <h4 class="mb-0 text-danger"><?php echo $indexStats['needs_improvement']; ?></h4>
                                            <small>يحتاج تحسين</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white py-3">
                                <h5 class="mb-0">
                                    <i class="fas fa-trophy me-2 text-warning"></i>
                                    أفضل 3 أحياء
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php foreach (array_slice($recentNeighborhoods, 0, 3) as $index => $n): ?>
                                    <?php $category = getIndexCategory($n['total_score'] ?? 0); ?>
                                    <div class="d-flex align-items-center mb-3 <?php echo $index < 3 ? '' : 'opacity-50'; ?>">
                                        <div class="me-3">
                                            <?php if ($index === 0): ?>
                                                <i class="fas fa-trophy text-warning"></i>
                                            <?php elseif ($index === 1): ?>
                                                <i class="fas fa-medal text-secondary"></i>
                                            <?php elseif ($index === 2): ?>
                                                <i class="fas fa-medal" style="color: #b45309;"></i>
                                            <?php else: ?>
                                                <span class="badge bg-secondary"><?php echo $index + 1; ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-bold"><?php echo $n['name']; ?></div>
                                            <small class="text-muted"><?php echo number_format($n['total_score'] ?? 0, 1); ?> / 100</small>
                                        </div>
                                        <span class="quality-indicator <?php echo $category['class']; ?>">
                                            <?php echo $category['label']; ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- آخر البلاغات -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-file-alt me-2 text-info"></i>
                            آخر البلاغات
                        </h5>
                        <a href="reports/index.php" class="btn btn-sm btn-outline-primary">
                            عرض الكل
                            <i class="fas fa-arrow-left me-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>الحي</th>
                                        <th>نوع البلاغ</th>
                                        <th>الحالة</th>
                                        <th>التاريخ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentReports as $report): ?>
                                        <tr>
                                            <td><?php echo $report['id']; ?></td>
                                            <td><?php echo $report['neighborhood_name']; ?></td>
                                            <td><?php echo $report['report_type']; ?></td>
                                            <td>
                                                <?php
                                                $statusClass = $report['status'] === 'completed' ? 'success' : ($report['status'] === 'in_progress' ? 'warning' : 'danger');
                                                $statusLabel = $report['status'] === 'completed' ? 'منجز' : ($report['status'] === 'in_progress' ? 'قيد التنفيذ' : 'معلق');
                                                ?>
                                                <span class="badge bg-<?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span>
                                            </td>
                                            <td><?php echo formatArabicDate($report['created_at']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- أزرار الإجراءات السريعة -->
                <div class="row g-4 mt-2">
                    <div class="col-md-4">
                        <a href="neighborhoods/add.php" class="card border-0 shadow-sm text-decoration-none hover-card">
                            <div class="card-body text-center py-4">
                                <i class="fas fa-plus-circle fa-2x text-primary mb-3"></i>
                                <h5>إضافة حي جديد</h5>
                                <p class="text-muted mb-0">إضافة حي جديد إلى النظام</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="reports/add.php" class="card border-0 shadow-sm text-decoration-none hover-card">
                            <div class="card-body text-center py-4">
                                <i class="fas fa-file-medical fa-2x text-success mb-3"></i>
                                <h5>إضافة بلاغ جديد</h5>
                                <p class="text-muted mb-0">تسجيل بلاغ جديد</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="../api/calculate-index.php" class="card border-0 shadow-sm text-decoration-none hover-card">
                            <div class="card-body text-center py-4">
                                <i class="fas fa-calculator fa-2x text-warning mb-3"></i>
                                <h5>حساب المؤشرات</h5>
                                <p class="text-muted mb-0">إعادة حساب جميع المؤشرات</p>
                            </div>
                        </a>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // تبديل الشريط الجانبي
        document.getElementById('toggleSidebar')?.addEventListener('click', function() {
           document.getElementById('sidebar').classList.toggle('show');
        });
    </script>
</body>
</html>
