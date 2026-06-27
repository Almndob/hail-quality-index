<?php
/**
 * تعديل بيانات حي
 */

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit;
}

if ($_SESSION['user_role'] !== 'admin') {
    setErrorMessage('ليس لديك صلاحية لهذه العملية');
    header('Location: index.php');
    exit;
}

require_once '../../includes/db.php';
require_once '../../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM neighborhoods WHERE id = ?");
$stmt->execute([$id]);
$neighborhood = $stmt->fetch();

if (!$neighborhood) {
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $name_en = sanitize($_POST['name_en'] ?? '');
    $area_km2 = (float)($_POST['area_km2'] ?? 0);
    $population = (int)($_POST['population'] ?? 0);
    $latitude = (float)($_POST['latitude'] ?? 0);
    $longitude = (float)($_POST['longitude'] ?? 0);
    $description = sanitize($_POST['description'] ?? '');

    if (empty($name)) {
        $errors['name'] = 'يرجى إدخال اسم الحي';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE neighborhoods SET name = ?, name_en = ?, area_km2 = ?, population = ?, latitude = ?, longitude = ?, description = ? WHERE id = ?");
            $stmt->execute([$name, $name_en, $area_km2, $population, $latitude, $longitude, $description, $id]);

            setSuccessMessage('تم تحديث بيانات الحي بنجاح');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $errors['general'] = 'حدث خطأ أثناء تحديث البيانات';
        }
    }
}

$pageTitle = 'تعديل بيانات الحي';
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
                <li class="nav-item"><a href="index.php" class="nav-link active"><i class="fas fa-building me-2"></i>إدارة الأحياء</a></li>
                <li class="nav-item"><a href="index.php" class="nav-link "><i class="fas fa-file-alt me-2"></i>إدارة البلاغات</a></li>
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
            <header class="bg-white shadow-sm py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <a href="index.php" class="btn btn-link text-decoration-none"><i class="fas fa-arrow-right me-2"></i>العودة</a>
                    <h4 class="mb-0 d-inline ms-3"><?php echo $pageTitle; ?></h4>
                </div>
            </header>

            <main class="p-4">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <?php if (isset($errors['general'])): ?>
                                    <div class="alert alert-danger"><?php echo $errors['general']; ?></div>
                                <?php endif; ?>

                                <form method="POST" action="" class="needs-validation" novalidate>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">اسم الحي <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" name="name" value="<?php echo $neighborhood['name']; ?>" required>
                                            <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?php echo $errors['name']; ?></div><?php endif; ?>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">الاسم بالإنجليزية</label>
                                            <input type="text" class="form-control" name="name_en" value="<?php echo $neighborhood['name_en']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">عدد السكان</label>
                                            <input type="number" class="form-control" name="population" value="<?php echo $neighborhood['population']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">المساحة (كم²)</label>
                                            <input type="number" step="0.01" class="form-control" name="area_km2" value="<?php echo $neighborhood['area_km2']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">خط العرض</label>
                                            <input type="number" step="0.00000001" class="form-control" name="latitude" value="<?php echo $neighborhood['latitude']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">خط الطول</label>
                                            <input type="number" step="0.00000001" class="form-control" name="longitude" value="<?php echo $neighborhood['longitude']; ?>">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">الوصف</label>
                                            <textarea class="form-control" name="description" rows="3"><?php echo $neighborhood['description']; ?></textarea>
                                        </div>
                                        <div class="col-12">
                                            <hr>
                                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>حفظ التغييرات</button>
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
