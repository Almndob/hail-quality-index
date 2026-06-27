<?php
/**
 * إدارة الحدائق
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
    if ($_SESSION['user_role'] === 'admin') {
        $neighborhood_id = (int)($_POST['neighborhood_id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $area_m2 = (float)($_POST['area_m2'] ?? 0);
        $status = sanitize($_POST['status'] ?? 'active');

        try {
            $stmt = $pdo->prepare("INSERT INTO parks (neighborhood_id, name, area_m2, status) VALUES (?, ?, ?, ?)");
            $stmt->execute([$neighborhood_id, $name, $area_m2, $status]);
            setSuccessMessage('تم إضافة الحديقة بنجاح');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $errors['general'] = 'حدث خطأ';
        }
    } else {
        setErrorMessage('ليس لديك صلاحية');
        header('Location: index.php');
        exit;
    }
}

// Get parks
$stmt = $pdo->query("
    SELECT p.*, n.name as neighborhood_name
    FROM parks p
    JOIN neighborhoods n ON p.neighborhood_id = n.id
    ORDER BY n.name, p.name
");
$parks = $stmt->fetchAll();

$pageTitle = 'إدارة الحدائق';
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
                <li class="nav-item"><a href="index.php" class="nav-link"><i class="fas fa-file-alt me-2"></i>إدارة البلاغات</a></li>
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
            <header class="bg-white shadow-sm py-3 px-4 d-flex justify-content-between">
                <h4 class="mb-0"><?php echo $pageTitle; ?></h4>
                <?php if ($_SESSION['user_role'] === 'admin'): ?>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-2"></i>إضافة</button>
                <?php endif; ?>
            </header>

            <main class="p-4">
                <?php if ($msg = getSuccessMessage()): ?>
                    <div class="alert alert-success"><?php echo $msg; ?></div>
                <?php endif; ?>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr><th>#</th><th>الحديقة</th><th>الحي</th><th>المساحة (م²)</th><th>الحالة</th><th>الإجراءات</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($parks as $p): ?>
                                    <tr>
                                        <td><?php echo $p['id']; ?></td>
                                        <td><strong><?php echo $p['name']; ?></strong></td>
                                        <td><?php echo $p['neighborhood_name']; ?></td>
                                        <td><?php echo number_format($p['area_m2']); ?></td>
                                        <td><span class="badge bg-<?php echo $p['status'] === 'active' ? 'success' : ($p['status'] === 'maintenance' ? 'warning' : 'secondary'); ?>"><?php echo $p['status'] === 'active' ? 'نشط' : ($p['status'] === 'maintenance' ? 'صيانة' : 'مغلق'); ?></span></td>
                                        <td>
                                            <a href="edit.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                            <a href="delete.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنت متأكد؟')"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">إضافة حديقة جديدة</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">الحي</label>
                            <select class="form-select" name="neighborhood_id" required>
                                <?php foreach ($neighborhoods as $n): ?>
                                    <option value="<?php echo $n['id']; ?>"><?php echo $n['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">اسم الحديقة</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">المساحة (م²)</label>
                            <input type="number" step="0.01" class="form-control" name="area_m2" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الحالة</label>
                            <select class="form-select" name="status">
                                <option value="active">نشط</option>
                                <option value="maintenance">صيانة</option>
                                <option value="closed">مغلق</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">حفظ</button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
