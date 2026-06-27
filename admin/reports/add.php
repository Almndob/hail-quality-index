<?php
/**
 * إضافة بلاغ
 */

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../includes/db.php';
require_once '../../includes/functions.php';

$neighborhoods = getAllNeighborhoods();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $neighborhood_id = (int)($_POST['neighborhood_id'] ?? 0);
    $report_type = sanitize($_POST['report_type'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $priority = sanitize($_POST['priority'] ?? 'medium');

    try {
        $stmt = $pdo->prepare("INSERT INTO reports (neighborhood_id, report_type, description, priority) VALUES (?, ?, ?, ?)");
        $stmt->execute([$neighborhood_id, $report_type, $description, $priority]);

        setSuccessMessage('تم إضافة البلاغ بنجاح');
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        $errors['general'] = 'حدث خطأ أثناء إضافة البلاغ';
    }
}

$pageTitle = 'إضافة بلاغ جديد';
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
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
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
                <li class="nav-item"><a href="../dashboard.php" class="nav-link"><i class="fas fa-home me-2"></i>لوحة التحكم</a></li>
                <li class="nav-item"><a href="../neighborhoods/index.php" class="nav-link"><i class="fas fa-building me-2"></i>إدارة الأحياء</a></li>
                <li class="nav-item"><a href="index.php" class="nav-link active"><i class="fas fa-file-alt me-2"></i>إدارة البلاغات</a></li>
                <li class="nav-item"><a href="../parks/index.php" class="nav-link"><i class="fas fa-tree me-2"></i>إدارة الحدائق</a></li>
                <li class="nav-item"><a href="../infrastructure/index.php" class="nav-link"><i class="fas fa-lightbulb me-2"></i>البنية التحتية</a></li>
                <li class="nav-item"><a href="../analytics.php" class="nav-link"><i class="fas fa-chart-bar me-2"></i>التحليلات</a></li>
                <li class="nav-item"><a href="../settings.php" class="nav-link"><i class="fas fa-cog me-2"></i>الإعدادات</a></li>
                 <li class="nav-item mt-3">
                    <a href="../../index.php" class="nav-link" target="_blank">
                        <i class="fas fa-external-link-alt me-2"></i>
                        عرض الموقع
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../logout.php" class="nav-link">
                        <i class="fas fa-sign-out-alt me-2"></i>
                        تسجيل الخروج
                    </a>
                </li>
            </ul>
        </nav>

        <div class="flex-grow-1 main-content">
            <header class="bg-white shadow-sm py-3 px-4">
                <a href="index.php" class="btn btn-link text-decoration-none"><i class="fas fa-arrow-right me-2"></i>العودة</a>
                <h4 class="mb-0 d-inline ms-3"><?php echo $pageTitle; ?></h4>
            </header>

            <main class="p-4">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <form method="POST" action="" class="needs-validation" novalidate>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">الحي <span class="text-danger">*</span></label>
                                            <select class="form-select" name="neighborhood_id" required>
                                                <option value="">اختر الحي</option>
                                                <?php foreach ($neighborhoods as $n): ?>
                                                    <option value="<?php echo $n['id']; ?>"><?php echo $n['name']; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">نوع البلاغ <span class="text-danger">*</span></label>
                                            <select class="form-select" name="report_type" required>
                                                <option value="إنارة">إنارة</option>
                                                <option value="نظافة">نظافة</option>
                                                <option value="حفر">حفر</option>
                                                <option value="حدائق">حدائق</option>
                                                <option value="أخرى">أخرى</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">الأولوية</label>
                                            <select class="form-select" name="priority">
                                                <option value="low">منخفضة</option>
                                                <option value="medium" selected>متوسطة</option>
                                                <option value="high">عالية</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">الوصف</label>
                                            <textarea class="form-control" name="description" rows="4"></textarea>
                                        </div>
                                        <div class="col-12">
                                            <hr>
                                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>حفظ</button>
                                            <a href="index.php" class="btn btn-outline-secondary ms-2">إلغاء</a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
