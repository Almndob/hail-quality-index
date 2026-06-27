<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../includes/db.php';
require_once '../../includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    header('Location: index.php');
    exit;
}

/* ===== جلب بيانات الحي ===== */
$stmt = $pdo->prepare("SELECT * FROM neighborhoods WHERE id = ?");
$stmt->execute([$id]);
$neighborhood = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$neighborhood) {
    die("الحي غير موجود");
}

/* ===== جلب المؤشرات من جدول الجودة ===== */
$stmt = $pdo->prepare("
    SELECT *
    FROM quality_index
    WHERE neighborhood_id = ?
");
$stmt->execute([$id]);
$index = $stmt->fetch(PDO::FETCH_ASSOC);

/* ===== إذا لا يوجد مؤشر نحسبه ===== */
if (!$index) {
    $index = calculateQualityIndex($id);
}

/* ===== القيم ===== */
$reports = (float)($index['reports_score'] ?? 0);
$parks = (float)($index['parks_score'] ?? 0);
$infra = (float)($index['infrastructure_score'] ?? 0);
$total_score = (float)($index['total_score'] ?? 0);

/* ===== التصنيف ===== */
$category = getIndexCategory($total_score);
?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تفاصيل الحي</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">

<style>
body{
    background:#f4f6fb;
    font-family: 'Tajawal', sans-serif;
}

/* Header */
.page-header{
    background: linear-gradient(135deg,#2563eb,#1e40af);
    color:#fff;
    padding:20px;
    border-radius:15px;
    margin-bottom:20px;
}

/* Cards */
.card{
    border-radius:15px;
    border:none;
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* Stat card */
.stat-box{
    text-align:center;
    padding:20px;
}

.stat-box i{
    font-size:28px;
    margin-bottom:10px;
}

/* Progress */
.progress{
    height:14px;
    border-radius:10px;
    overflow:hidden;
}
.progress-bar{
    border-radius:10px;
}

/* Badge */
.badge-custom{
    padding:8px 15px;
    font-size:13px;
    border-radius:20px;
}

/* Sidebar spacing fix */
.main-content{
    padding:20px;
}
</style>
</head>

<body>

<div class="d-flex">

    <!-- Sidebar (كما هو بدون تغيير) -->
    <nav class="sidebar bg-dark text-white" id="sidebar">

        <div class="sidebar-header p-3 border-bottom border-secondary">
            <a href="../../index.php" class="d-flex align-items-center text-white text-decoration-none">
                <i class="fas fa-chart-line me-2 fs-4"></i>
                <span class="fs-5 fw-bold">مؤشر جودة الحياة</span>
            </a>
        </div>

        <ul class="nav flex-column p-2">

            <li class="nav-item">
                <a href="../dashboard.php" class="nav-link text-white">
                    <i class="fas fa-home me-2"></i> لوحة التحكم
                </a>
            </li>

            <li class="nav-item">
                <a href="index.php" class="nav-link text-white active">
                    <i class="fas fa-building me-2"></i> إدارة الأحياء
                </a>
            </li>

            <li class="nav-item">
                <a href="../reports/index.php" class="nav-link text-white">
                    <i class="fas fa-file-alt me-2"></i> إدارة البلاغات
                </a>
            </li>

            <li class="nav-item">
                <a href="../parks/index.php" class="nav-link text-white">
                    <i class="fas fa-tree me-2"></i> إدارة الحدائق
                </a>
            </li>

            <li class="nav-item">
                <a href="../infrastructure/index.php" class="nav-link text-white">
                    <i class="fas fa-lightbulb me-2"></i> البنية التحتية
                </a>
            </li>

            <li class="nav-item">
                <a href="../analytics.php" class="nav-link text-white">
                    <i class="fas fa-chart-bar me-2"></i> التحليلات
                </a>
            </li>

            <li class="nav-item">
                <a href="../settings.php" class="nav-link text-white">
                    <i class="fas fa-cog me-2"></i> الإعدادات
                </a>
            </li>

            <hr class="text-secondary">

            <li class="nav-item">
                <a href="../../index.php" class="nav-link text-white" target="_blank">
                    <i class="fas fa-external-link-alt me-2"></i> عرض الموقع
                </a>
            </li>

            <li class="nav-item">
                <a href="../logout.php" class="nav-link text-danger">
                    <i class="fas fa-sign-out-alt me-2"></i> تسجيل الخروج
                </a>
            </li>

        </ul>
    </nav>

    <!-- Main -->
    <div class="flex-grow-1 main-content">

        <!-- Header -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-1"><?php echo $neighborhood['name']; ?></h3>
                    <small class="opacity-75">
                        <?php echo $neighborhood['description'] ?: 'لا يوجد وصف'; ?>
                    </small>
                </div>

                <a href="index.php" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>
        </div>

        <!-- مؤشر الجودة -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">

                <h5 class="mb-3">مؤشر جودة الحياة</h5>

                <div class="progress mb-3">
                    <div class="progress-bar"
                         style="width: <?php echo $total_score; ?>%;
                         background: <?php echo $category['color']; ?>;">
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <h4 style="color: <?php echo $category['color']; ?>">
                        <?php echo number_format($total_score,1); ?>/100
                    </h4>

                    <span class="badge badge-custom"
                          style="background: <?php echo $category['color']; ?>">
                        <?php echo $category['label']; ?>
                    </span>
                </div>

            </div>
        </div>

        <!-- الإحصائيات -->
        <div class="row g-4">

            <div class="col-md-4">
                <div class="card shadow-sm stat-box">
                    <i class="fas fa-file-alt text-primary"></i>
                    <h6>البلاغات</h6>
                    <h4><?php echo number_format($reports,1); ?></h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm stat-box">
                    <i class="fas fa-tree text-success"></i>
                    <h6>الحدائق</h6>
                    <h4><?php echo number_format($parks,1); ?></h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm stat-box">
                    <i class="fas fa-lightbulb text-warning"></i>
                    <h6>البنية التحتية</h6>
                    <h4><?php echo number_format($infra,1); ?></h4>
                </div>
            </div>

        </div>

        <!-- معلومات -->
        <div class="card mt-4 shadow-sm">
            <div class="card-body">
                <div class="row text-center">

                    <div class="col-md-6 border-end">
                        <h6>السكان</h6>
                        <h5><?php echo number_format($neighborhood['population'] ?? 0); ?></h5>
                    </div>

                    <div class="col-md-6">
                        <h6>المساحة</h6>
                        <h5><?php echo number_format($neighborhood['area_km2'] ?? 0,2); ?> كم²</h5>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>