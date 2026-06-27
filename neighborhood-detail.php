<?php
/**
 * صفحة تفاصيل الحي
 * نظام التصنيف الذكي لأحياء منطقة حائل
 */

require_once 'includes/header.php';

// الحصول على معرف الحي
$neighborhoodId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$neighborhoodId) {
    header('Location: neighborhoods.php');
    exit;
}

// الحصول على بيانات الحي
$neighborhood = getNeighborhoodById($neighborhoodId);

if (!$neighborhood) {
    header('Location: neighborhoods.php');
    exit;
}

// الحصول على المؤشر (دالة getQualityIndex تحسب تلقائياً إذا لم يكن موجوداً)
$qualityIndex = getQualityIndex($neighborhoodId);
$category = getIndexCategory($qualityIndex['total_score'] ?? 0);

// الحصول على البلاغات
global $pdo;
$stmt = $pdo->prepare("
    SELECT * FROM reports
    WHERE neighborhood_id = ?
    ORDER BY created_at DESC
    LIMIT 10
");
$stmt->execute([$neighborhoodId]);
$recentReports = $stmt->fetchAll();

// الحصول على الحدائق
$stmt = $pdo->prepare("SELECT * FROM parks WHERE neighborhood_id = ?");
$stmt->execute([$neighborhoodId]);
$parks = $stmt->fetchAll();

// الحصول على البنية التحتية
$stmt = $pdo->prepare("SELECT * FROM infrastructure WHERE neighborhood_id = ?");
$stmt->execute([$neighborhoodId]);
$infrastructure = $stmt->fetch();

$pageTitle = $neighborhood['name'];
?>

<!-- رأس الصفحة -->
<section class="detail-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-2">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" class="text-white-50">الرئيسية</a></li>
                        <li class="breadcrumb-item"><a href="neighborhoods.php" class="text-white-50">الأحياء</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page"><?php echo $neighborhood['name']; ?></li>
                    </ol>
                </nav>
                <h1 class="mb-2">
                    <i class="fas fa-building me-2"></i>
                    <?php echo $neighborhood['name']; ?>
                </h1>
                <?php if ($neighborhood['name_en']): ?>
                    <p class="text-white-50 mb-0"><?php echo $neighborhood['name_en']; ?></p>
                <?php endif; ?>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="quality-indicator <?php echo $category['class']; ?>">
                    <i class="fas fa-chart-line me-1"></i>
                    <?php echo $category['label']; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- المحتوى -->
<section class="container mb-5">
    <!-- المؤشر الرئيسي -->
    <div class="row mb-4">
        <div class="col-lg-4">
            <div class="chart-container text-center h-100">
                <h4 class="mb-4">مؤشر جودة الحياة</h4>
                <div class="score-circle mb-3" style="border: 4px solid <?php echo $category['color']; ?>">
                    <span class="score-value" style="color: <?php echo $category['color']; ?>">
                        <?php echo number_format($qualityIndex['total_score'] ?? 0, 1); ?>
                    </span>
                    <span class="score-label">من 100</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar" role="progressbar"
                         style="width: <?php echo $qualityIndex['total_score']; ?>%; background: <?php echo $category['color']; ?>"></div>
                </div>
                <p class="text-muted mt-2 mb-0">
                    آخر تحديث: <?php echo formatArabicDate($qualityIndex['calculated_at']); ?>
                </p>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="chart-container h-100">
                <h4 class="mb-4">المؤشرات الفرعية</h4>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="p-3 bg-excellent rounded h-100">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-file-alt fa-2x text-success me-3"></i>
                                <div>
                                    <h3 class="mb-0 text-success"><?php echo number_format($qualityIndex['reports_score'], 1); ?></h3>
                                    <small class="text-muted">من 100</small>
                                </div>
                            </div>
                            <h5>نسبة رضا البلاغات</h5>
                            <p class="text-muted small mb-0">40% من وزن المؤشر الكلي</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-good rounded h-100">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-tree fa-2x text-warning me-3"></i>
                                <div>
                                    <h3 class="mb-0 text-warning"><?php echo number_format($qualityIndex['parks_score'], 1); ?></h3>
                                    <small class="text-muted">من 100</small>
                                </div>
                            </div>
                            <h5>مؤشر الحدائق</h5>
                            <p class="text-muted small mb-0">30% من وزن المؤشر الكلي</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-medium rounded h-100">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-lightbulb fa-2x" style="color: #f97316;"></i>
                                <div style="margin-right: 12px;">
                                    <h3 class="mb-0" style="color: #f97316;"><?php echo number_format($qualityIndex['infrastructure_score'], 1); ?></h3>
                                    <small class="text-muted">من 100</small>
                                </div>
                            </div>
                            <h5>مؤشر البنية التحتية</h5>
                            <p class="text-muted small mb-0">30% من وزن المؤشر الكلي</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- المعلومات الأساسية -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="chart-container">
                <h4 class="mb-4">
                    <i class="fas fa-info-circle me-2 text-primary"></i>
                    معلومات الحي
                </h4>
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <th width="40%"><i class="fas fa-map-marker-alt me-2 text-muted"></i>الموقع</th>
                                    <td><?php echo $neighborhood['name']; ?></td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-expand-arrows-alt me-2 text-muted"></i>المساحة</th>
                                    <td><?php echo number_format($neighborhood['area_km2'], 2); ?> كم²</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-users me-2 text-muted"></i>عدد السكان</th>
                                    <td><?php echo number_format($neighborhood['population']); ?> نسمة</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <div id="neighborhood-map" style="height: 200px; border-radius: 8px;"></div>
                    </div>
                </div>
                <?php if ($neighborhood['description']): ?>
                    <hr>
                    <p class="text-muted mb-0"><?php echo $neighborhood['description']; ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="chart-container">
                <h4 class="mb-4">
                    <i class="fas fa-chart-pie me-2 text-primary"></i>
                    ملخص البلاغات
                </h4>
                <canvas id="reportsChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- الحدائق -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="chart-container">
                <h4 class="mb-4">
                    <i class="fas fa-tree me-2 text-success"></i>
                    الحدائق والمتنزهات
                    <span class="badge bg-success ms-2"><?php echo count($parks); ?></span>
                </h4>
                <?php if (count($parks) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>الاسم</th>
                                    <th>المساحة (م²)</th>
                                    <th>الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($parks as $park): ?>
                                    <tr>
                                        <td><?php echo $park['name']; ?></td>
                                        <td><?php echo number_format($park['area_m2']); ?></td>
                                        <td>
                                            <?php
                                            $statusClass = $park['status'] === 'active' ? 'success' : ($park['status'] === 'maintenance' ? 'warning' : 'danger');
                                            $statusLabel = $park['status'] === 'active' ? 'نشط' : ($park['status'] === 'maintenance' ? 'صيانة' : 'مغلق');
                                            ?>
                                            <span class="status-badge <?php echo $statusClass; ?>">
                                                <?php echo $statusLabel; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php
                    $totalArea = array_sum(array_column($parks, 'area_m2'));
                    ?>
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        إجمالي مساحة الحدائق: <strong><?php echo number_format($totalArea); ?> م²</strong>
                        | المساحة لكل 1000 نسمة: <strong><?php echo number_format($totalArea / $neighborhood['population'] * 1000, 1); ?> م²</strong>
                    </div>
                <?php else: ?>
                    <div class="alert alert-secondary mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        لا توجد حدائق مسجلة لهذا الحي
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- البنية التحتية -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="chart-container">
                <h4 class="mb-4">
                    <i class="fas fa-lightbulb me-2 text-warning"></i>
                    البنية التحتية
                </h4>
                <?php if ($infrastructure): ?>
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">أعمدة الإنارة</h5>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded text-center">
                                        <h3 class="mb-0 text-primary"><?php echo $infrastructure['total_poles']; ?></h3>
                                        <small class="text-muted">الإجمالي</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-success text-white rounded text-center">
                                        <h3 class="mb-0"><?php echo $infrastructure['working_poles']; ?></h3>
                                        <small>العاملة</small>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>نسبة الإنارة العاملة</span>
                                    <span><?php echo number_format(($infrastructure['working_poles'] / $infrastructure['total_poles']) * 100, 1); ?>%</span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-success" role="progressbar"
                                         style="width: <?php echo ($infrastructure['working_poles'] / $infrastructure['total_poles']) * 100; ?>%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5 class="mb-3">الشوارع</h5>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded text-center">
                                        <h3 class="mb-0 text-primary"><?php echo number_format($infrastructure['total_roads_km'], 1); ?></h3>
                                        <small class="text-muted">إجمالي الطول (كم)</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-success text-white rounded text-center">
                                        <h3 class="mb-0"><?php echo number_format($infrastructure['paved_roads_km'], 1); ?></h3>
                                        <small>المعبدة (كم)</small>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>نسبة الطرق المعبدة</span>
                                    <span><?php echo number_format(($infrastructure['paved_roads_km'] / $infrastructure['total_roads_km']) * 100, 1); ?>%</span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-primary" role="progressbar"
                                         style="width: <?php echo ($infrastructure['paved_roads_km'] / $infrastructure['total_roads_km']) * 100; ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-secondary mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        لا توجد بيانات للبنية التحتية لهذا الحي
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- البلاغات الأخيرة -->
    <div class="row">
        <div class="col-12">
            <div class="chart-container">
                <h4 class="mb-4">
                    <i class="fas fa-file-alt me-2 text-info"></i>
                    آخر البلاغات
                </h4>
                <?php if (count($recentReports) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>نوع البلاغ</th>
                                    <th>الوصف</th>
                                    <th>الحالة</th>
                                    <th>التاريخ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentReports as $report): ?>
                                    <tr>
                                        <td><?php echo $report['id']; ?></td>
                                        <td><?php echo $report['report_type']; ?></td>
                                        <td><?php echo $report['description'] ?: '-'; ?></td>
                                        <td>
                                            <?php
                                            $statusClass = $report['status'] === 'completed' ? 'success' : ($report['status'] === 'in_progress' ? 'warning' : 'danger');
                                            $statusLabel = $report['status'] === 'completed' ? 'منجز' : ($report['status'] === 'in_progress' ? 'قيد التنفيذ' : 'معلق');
                                            ?>
                                            <span class="status-badge <?php echo $statusClass; ?>">
                                                <?php echo $statusLabel; ?>
                                            </span>
                                        </td>
                                        <td><?php echo formatArabicDate($report['created_at']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-secondary mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        لا توجد بلاغات لهذا الحي
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php
// حساب إحصائيات البلاغات
$totalReports = count($recentReports);
$completedReports = count(array_filter($recentReports, fn($r) => $r['status'] === 'completed'));
$inProgressReports = count(array_filter($recentReports, fn($r) => $r['status'] === 'in_progress'));
$pendingReports = count(array_filter($recentReports, fn($r) => $r['status'] === 'pending'));

$extraScripts = '
<script src="assets/js/charts.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // تهيئة الخريطة
    if (typeof L !== "undefined") {
        const map = L.map("neighborhood-map").setView([' . $neighborhood['latitude'] . ', ' . $neighborhood['longitude'] . '], 14);
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution: "© OpenStreetMap contributors"
        }).addTo(map);
        L.circleMarker([' . $neighborhood['latitude'] . ', ' . $neighborhood['longitude'] . '], {
            radius: 10,
            fillColor: "#2563eb",
            fillOpacity: 0.8,
            color: "#1e40af",
            weight: 3
        }).addTo(map).bindPopup("' . $neighborhood['name'] . '");
    }

    // رسم بياني البلاغات
    const ctx = document.getElementById("reportsChart");
    if (ctx) {
        new Chart(ctx, {
            type: "doughnut",
            data: {
                labels: ["منجز", "قيد التنفيذ", "معلق"],
                datasets: [{
                    data: [' . $completedReports . ', ' . $inProgressReports . ', ' . $pendingReports . '],
                    backgroundColor: ["#22c55e", "#f97316", "#ef4444"],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: "bottom",
                        labels: {
                            font: { family: "Tajawal" }
                        }
                    }
                }
            }
        });
    }
});
</script>
';

require_once 'includes/footer.php';
