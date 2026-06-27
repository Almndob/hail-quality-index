<?php
/**
 * الصفحة الرئيسية
 * نظام التصنيف الذكي لأحياء منطقة حائل
 */

$pageTitle = 'الصفحة الرئيسية';
require_once 'includes/header.php';

// الحصول على البيانات
require_once 'includes/functions.php';
$stats = getDashboardStats();
$neighborhoods = getAllQualityIndexes();
?>

<!-- قسم البطل -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="mb-3">
                    <i class="fas fa-map-marked-alt me-2"></i>
                    مؤشر جودة الحياة في أحياء حائل
                </h1>
                <p class="mb-4">
                    نظام ذكي لتقييم ومتابعة جودة الحياة في أحياء منطقة حائل،
                    يوفر معياراً رقمياً واضحاً لدعم اتخاذ القرار الفعال لتحسين الخدمات
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="neighborhoods.php" class="btn btn-light btn-lg">
                        <i class="fas fa-building me-2"></i>
                        تصفح الأحياء
                    </a>
                    <a href="ranking.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-trophy me-2"></i>
                        الترتيب
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <div class="hero-icon">
                    <i class="fas fa-chart-pie"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- إحصائيات سريعة -->
<section class="container mb-5">
    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-building text-primary"></i>
                </div>
                <div class="stat-number"><?php echo $stats['neighborhoods']; ?></div>
                <div class="stat-label">عدد الأحياء</div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-circle text-warning"></i>
                </div>
                <div class="stat-number"><?php echo $stats['reports']; ?></div>
                <div class="stat-label">إجمالي البلاغات</div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check-circle text-success"></i>
                </div>
                <div class="stat-number"><?php echo $stats['completed_reports']; ?></div>
                <div class="stat-label">البلاغات المنجزة</div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-tree text-success"></i>
                </div>
                <div class="stat-number"><?php echo $stats['parks']; ?></div>
                <div class="stat-label">الحدائق والمتنزهات</div>
            </div>
        </div>
    </div>
</section>

<!-- الخريطة -->
<section class="container mb-5">
    <div class="row">
        <div class="col-12">
            <div class="chart-container">
                <h4 class="mb-4">
                    <i class="fas fa-map-marked-alt me-2 text-primary"></i>
                    خريطة أحياء حائل
                </h4>
                <div class="map-container">
                    <div id="map"></div>
                    <div class="map-legend">
                        <h6>دليل الألوان</h6>
                        <div class="map-legend-item">
                            <span class="legend-color" style="background: #22c55e;"></span>
                            <span>ممتاز (80-100)</span>
                        </div>
                        <div class="map-legend-item">
                            <span class="legend-color" style="background: #eab308;"></span>
                            <span>جيد (60-79)</span>
                        </div>
                        <div class="map-legend-item">
                            <span class="legend-color" style="background: #f97316;"></span>
                            <span>متوسط (40-59)</span>
                        </div>
                        <div class="map-legend-item">
                            <span class="legend-color" style="background: #ef4444;"></span>
                            <span>يحتاج تحسين (0-39)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- الأحياء المميزة -->
<section class="container mb-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4>
                    <i class="fas fa-star me-2 text-warning"></i>
                    أبرز الأحياء أداءً
                </h4>
                <a href="ranking.php" class="btn btn-outline-primary btn-sm">
                    عرض الجميع
                    <i class="fas fa-arrow-left me-1"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="row g-4">
        <?php
        $topNeighborhoods = array_slice($neighborhoods, 0, 3);
        foreach ($topNeighborhoods as $index => $neighborhood):
            $category = getIndexCategory($neighborhood['total_score']);
        ?>
            <div class="col-md-6 col-lg-4">
                <div class="neighborhood-card">
                    <div class="card-header">
                        <div>
                            <h5 class="mb-0"><?php echo $neighborhood['name']; ?></h5>
                            <small class="text-muted"><?php echo $index + 1; ?> / <?php echo count($neighborhoods); ?></small>
                        </div>
                        <?php if ($index < 3): ?>
                            <span class="rank-badge <?php echo $index === 0 ? 'gold' : ($index === 1 ? 'silver' : 'bronze'); ?>">
                                <?php echo $index + 1; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body text-center">
                        <div class="quality-indicator <?php echo $category['class']; ?> mb-3">
                            <i class="fas fa-chart-line me-1"></i>
                            <?php echo $category['label']; ?>
                        </div>
                        <div class="mb-3">
                            <span class="quality-score" style="color: <?php echo $category['color']; ?>">
                                <?php echo number_format($neighborhood['total_score'], 1); ?>
                            </span>
                            <span class="text-muted">/ 100</span>
                        </div>
                        <div class="progress-bar-container">
                            <div class="progress">
                                <div class="progress-bar bg-<?php echo $category['class'] === 'excellent' ? 'success' : ($category['class'] === 'good' ? 'warning' : ($category['class'] === 'medium' ? 'orange' : 'danger')); ?>"
                                     role="progressbar"
                                     style="width: <?php echo $neighborhood['total_score']; ?>%"></div>
                            </div>
                        </div>
                        <div class="row mt-3 text-muted small">
                            <div class="col-4">
                                <div>البلاغات</div>
                                <strong><?php echo $neighborhood['completed_reports']; ?>/<?php echo $neighborhood['total_reports']; ?></strong>
                            </div>
                            <div class="col-4">
                                <div>الحدائق</div>
                                <strong><?php echo $neighborhood['total_parks']; ?></strong>
                            </div>
                            <div class="col-4">
                                <div>السكان</div>
                                <strong><?php echo number_format($neighborhood['population']); ?></strong>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="neighborhood-detail.php?id=<?php echo $neighborhood['id']; ?>" class="btn btn-primary btn-sm w-100">
                            عرض التفاصيل
                            <i class="fas fa-arrow-left me-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- معلومات عن النظام -->
<section class="container mb-5">
    <div class="row">
        <div class="col-12">
            <div class="chart-container">
                <div class="row align-items-center">
                    <div class="col-lg-5">
                        <h4 class="mb-3">
                            <i class="fas fa-info-circle me-2 text-primary"></i>
                            كيف يعمل المؤشر؟
                        </h4>
                        <p class="text-muted mb-3">
                            يعتمد المؤشر على ثلاثة عوامل رئيسية يتم حسابها بشكل آلي:
                        </p>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>نسبة رضا البلاغات (40%)</strong>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>مؤشر الحدائق (30%)</strong>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>مؤشر البنية التحتية (30%)</strong>
                            </li>
                        </ul>
                        <a href="about.php" class="btn btn-outline-primary mt-3">
                            معرفة المزيد
                            <i class="fas fa-arrow-left me-1"></i>
                        </a>
                    </div>
                    <div class="col-lg-7">
                        <canvas id="overviewChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$extraScripts = '
<script src="assets/js/map.js"></script>
<script src="assets/js/charts.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // رسم بياني عام للمؤشرات
    const ctx = document.getElementById("overviewChart");
    if (ctx) {
        new Chart(ctx, {
            type: "bar",
            data: {
                labels: ' . json_encode(array_column($neighborhoods, 'name')) . ',
                datasets: [{
                    label: "مؤشر جودة الحياة",
                    data: ' . json_encode(array_column($neighborhoods, 'total_score')) . ',
                    backgroundColor: ' . json_encode(array_map(function($n) {
                        return getIndexCategory($n['total_score'])['color'];
                    }, $neighborhoods)) . ',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            font: { family: "Tajawal" }
                        }
                    },
                    x: {
                        ticks: {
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
