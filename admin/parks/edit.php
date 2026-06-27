<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
require_once '../../includes/db.php';
require_once '../../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM parks WHERE id = ?");
$stmt->execute([$id]);
$park = $stmt->fetch();
if (!$park) { header('Location: index.php'); exit; }
$neighborhoods = getAllNeighborhoods();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $neighborhood_id = (int)$_POST['neighborhood_id'];
    $name = sanitize($_POST['name']);
    $area_m2 = (float)$_POST['area_m2'];
    $status = sanitize($_POST['status']);
    $stmt = $pdo->prepare("UPDATE parks SET neighborhood_id=?, name=?, area_m2=?, status=? WHERE id=?");
    $stmt->execute([$neighborhood_id, $name, $area_m2, $status, $id]);
    setSuccessMessage('تم التحديث'); header('Location: index.php'); exit;
}
$pageTitle = 'تعديل الحديقة';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8"><title><?php echo $pageTitle; ?></title>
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
                <li class="nav-item"><a href="index.php" class="nav-link "><i class="fas fa-file-alt me-2"></i>إدارة البلاغات</a></li>
                <li class="nav-item"><a href="../parks/index.php" class="nav-link active"><i class="fas fa-tree me-2"></i>إدارة الحدائق</a></li>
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
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <form method="POST">
                                    <div class="mb-3">
                                        <label class="form-label">الحي</label>
                                        <select class="form-select" name="neighborhood_id" required>
                                            <?php foreach ($neighborhoods as $n): ?>
                                                <option value="<?php echo $n['id']; ?>" <?php echo $n['id'] == $park['neighborhood_id'] ? 'selected' : ''; ?>><?php echo $n['name']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">الاسم</label>
                                        <input type="text" class="form-control" name="name" value="<?php echo $park['name']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">المساحة (م²)</label>
                                        <input type="number" step="0.01" class="form-control" name="area_m2" value="<?php echo $park['area_m2']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">الحالة</label>
                                        <select class="form-select" name="status">
                                            <option value="active" <?php echo $park['status'] === 'active' ? 'selected' : ''; ?>>نشط</option>
                                            <option value="maintenance" <?php echo $park['status'] === 'maintenance' ? 'selected' : ''; ?>>صيانة</option>
                                            <option value="closed" <?php echo $park['status'] === 'closed' ? 'selected' : ''; ?>>مغلق</option>
                                        </select>
                                    </div>
                                    <hr>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>حفظ</button>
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
