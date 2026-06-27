<?php
/**
 * إدارة البلاغات
 */

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../includes/db.php';
require_once '../../includes/functions.php';

// Pagination
$page = (int)($_GET['page'] ?? 1);
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Filters
$status = $_GET['status'] ?? '';
$neighborhood = $_GET['neighborhood'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$where = [];
$params = [];

if ($status) {
    $where[] = "r.status = ?";
    $params[] = $status;
}

if ($neighborhood) {
    $where[] = "r.neighborhood_id = ?";
    $params[] = $neighborhood;
}

if ($search) {
    $where[] = "(r.description LIKE ? OR n.name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Get total count
$stmt = $pdo->prepare("SELECT COUNT(*) FROM reports r $whereClause");
$stmt->execute($params);
$totalReports = $stmt->fetchColumn();
$totalPages = ceil($totalReports / $perPage);

// Get reports
$stmt = $pdo->prepare("
    SELECT r.*, n.name as neighborhood_name
    FROM reports r
    JOIN neighborhoods n ON r.neighborhood_id = n.id
    $whereClause
    ORDER BY r.created_at DESC
    LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$reports = $stmt->fetchAll();

// Get neighborhoods for filter
$neighborhoods = getAllNeighborhoods();

$pageTitle = 'إدارة البلاغات';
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
                    <a href="../../logout.php" class="nav-link">
                        <i class="fas fa-sign-out-alt me-2"></i>
                        تسجيل الخروج
                    </a>
                </li>
            </ul>
        </nav>

        <div class="flex-grow-1 main-content">
            <header class="bg-white shadow-sm py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <button class="btn btn-link d-lg-none" id="toggleSidebar"><i class="fas fa-bars"></i></button>
                    <h4 class="mb-0 d-none d-lg-inline"><?php echo $pageTitle; ?></h4>
                </div>
                <div>
                    <a href="add.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>إضافة بلاغ</a>
                </div>
            </header>

            <main class="p-4">
                <!-- Messages -->
                <?php if ($msg = getSuccessMessage()): ?>
                    <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i><?php echo $msg; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                <?php endif; ?>

                <!-- Filters -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-3">
                                <input type="text" class="form-control" name="search" placeholder="بحث..." value="<?php echo $search; ?>">
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" name="neighborhood">
                                    <option value="">جميع الأحياء</option>
                                    <?php foreach ($neighborhoods as $n): ?>
                                        <option value="<?php echo $n['id']; ?>" <?php echo $neighborhood == $n['id'] ? 'selected' : ''; ?>><?php echo $n['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" name="status">
                                    <option value="">جميع الحالات</option>
                                    <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>معلق</option>
                                    <option value="in_progress" <?php echo $status === 'in_progress' ? 'selected' : ''; ?>>قيد التنفيذ</option>
                                    <option value="completed" <?php echo $status === 'completed' ? 'selected' : ''; ?>>منجز</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-2"></i>تصفية</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Table -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>الحي</th>
                                        <th>النوع</th>
                                        <th>الوصف</th>
                                        <th>الحالة</th>
                                        <th>التاريخ</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reports as $r): ?>
                                        <tr>
                                            <td><?php echo $r['id']; ?></td>
                                            <td><?php echo $r['neighborhood_name']; ?></td>
                                            <td><?php echo $r['report_type']; ?></td>
                                            <td><?php echo mb_substr($r['description'], 0, 50); ?>...</td>
                                            <td>
                                                <?php
                                                $statusClass = $r['status'] === 'completed' ? 'success' : ($r['status'] === 'in_progress' ? 'warning' : 'danger');
                                                $statusLabel = $r['status'] === 'completed' ? 'منجز' : ($r['status'] === 'in_progress' ? 'قيد التنفيذ' : 'معلق');
                                                ?>
                                                <span class="badge bg-<?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span>
                                            </td>
                                            <td><?php echo formatArabicDate($r['created_at']); ?></td>
                                            <td>
                                                <a href="edit.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                                <a href="delete.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنت متأكد؟')"><i class="fas fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <nav class="mt-4">
                        <ul class="pagination justify-content-center">
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&status=<?php echo $status; ?>&neighborhood=<?php echo $neighborhood; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
