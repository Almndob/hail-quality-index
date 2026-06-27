<?php
/**
 * إدارة الأحياء
 */

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../includes/db.php';
require_once '../../includes/functions.php';

// حساب المؤشرات
calculateAllQualityIndexes();

$neighborhoods = getAllQualityIndexes();

$pageTitle = 'إدارة الأحياء';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - نظام مؤشر جودة الحياة</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar bg-dark text-white" id="sidebar">
            <div class="sidebar-header p-3 border-bottom border-secondary">
                <a href="../../index.php" class="d-flex align-items-center text-white text-decoration-none">
                    <i class="fas fa-chart-line me-2 fs-4"></i>
                    <span class="fs-5 fw-bold">مؤشر جودة الحياة</span>
                </a>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="../dashboard.php" class="nav-link"><i class="fas fa-home me-2"></i>لوحة التحكم</a></li>
                <li class="nav-item"><a href="index.php" class="nav-link active"><i class="fas fa-building me-2"></i>إدارة الأحياء</a></li>
                <li class="nav-item"><a href="../reports/index.php" class="nav-link"><i class="fas fa-file-alt me-2"></i>إدارة البلاغات</a></li>
                <li class="nav-item"><a href="../parks/index.php" class="nav-link"><i class="fas fa-tree me-2"></i>إدارة الحدائق</a></li>
                <li class="nav-item"><a href="../infrastructure/index.php" class="nav-link"><i class="fas fa-lightbulb me-2"></i>البنية التحتية</a></li>
                <li class="nav-item"><a href="../analytics.php" class="nav-link"><i class="fas fa-chart-bar me-2"></i>التحليلات</a></li>
                <li class="nav-item"><a href="../settings.php" class="nav-link"><i class="fas fa-cog me-2"></i>الإعدادات</a></li>
                <li class="nav-item mt-3"><a href="../../index.php" class="nav-link" target="_blank"><i class="fas fa-external-link-alt me-2"></i>عرض الموقع</a></li>
                <li class="nav-item"><a href="../logout.php" class="nav-link"><i class="fas fa-sign-out-alt me-2"></i>تسجيل الخروج</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="flex-grow-1 main-content">
            <header class="bg-white shadow-sm py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <button class="btn btn-link d-lg-none" id="toggleSidebar"><i class="fas fa-bars"></i></button>
                    <h4 class="mb-0 d-none d-lg-inline"><?php echo $pageTitle; ?></h4>
                </div>
                <div>
                    <a href="add.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>إضافة حي</a>
                </div>
            </header>

            <main class="p-4">
                <!-- Messages -->
                <?php if ($msg = getSuccessMessage()): ?>
                    <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i><?php echo $msg; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                <?php endif; ?>
                <?php if ($msg = getErrorMessage()): ?>
                    <div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle me-2"></i><?php echo $msg; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                <?php endif; ?>

                <!-- Table -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>الاسم</th>
                                        <th>السكان</th>
                                        <th>المساحة (كم²)</th>
                                        <th>المؤشر الكلي</th>
                                        <th>التصنيف</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($neighborhoods as $n): ?>
                                        <?php $category = getIndexCategory($n['total_score'] ?? 0); ?>
                                        <tr>
                                            <td><?php echo $n['id']; ?></td>
                                            <td><strong><?php echo $n['name']; ?></strong></td>
                                            <td><?php echo number_format($n['population']); ?></td>
                                            <td><?php echo number_format($n['area_km2'], 2); ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="progress flex-grow-1 me-2" style="height: 6px; max-width: 60px;">
                                                        <div class="progress-bar" style="width: <?php echo $n['total_score'] ?? 0; ?>%; background: <?php echo $category['color']; ?>"></div>
                                                    </div>
                                                    <span class="fw-bold" style="color: <?php echo $category['color']; ?>"><?php echo number_format($n['total_score'] ?? 0, 1); ?></span>
                                                </div>
                                            </td>
                                            <td><span class="quality-indicator <?php echo $category['class']; ?>"><?php echo $category['label']; ?></span></td>
                                            <td>
                                                <a href="view.php?id=<?php echo $n['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                                                <a href="edit.php?id=<?php echo $n['id']; ?>" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></a>
                                                <a href="delete.php?id=<?php echo $n['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الحي؟')"><i class="fas fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('toggleSidebar')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('collapsed');
        });
    </script>
</body>
</html>
