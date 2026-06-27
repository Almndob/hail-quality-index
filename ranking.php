<?php
/**
 * صفحة ترتيب الأحياء
 * نظام التصنيف الذكي لأحياء منطقة حائل
 */

$pageTitle = 'الترتيب';
require_once 'includes/header.php';

$neighborhoods = getAllQualityIndexes();
?>

<!-- رأس الصفحة -->
<section class="detail-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="mb-3">
                    <i class="fas fa-trophy me-2"></i>
                    ترتيب أحياء منطقة حائل
                </h1>
                <p class="mb-0">
                    ترتيب الأحياء حسب مؤشر جودة الحياة (من الأفضل إلى الأسوأ)
                </p>
            </div>
        </div>
    </div>
</section>

<!-- المحتوى -->
<section class="container mb-5">
    <!-- الإحصائيات -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon text-success">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="stat-number"><?php echo $neighborhoods[0]['name'] ?? '-'; ?></div>
                <div class="stat-label">الحي الأعلى تقييمًا</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon text-warning">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-number"><?php echo number_format(array_sum(array_column($neighborhoods, 'total_score')) / count($neighborhoods), 1); ?></div>
                <div class="stat-label">متوسط المؤشر العام</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon text-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-number"><?php echo count(array_filter($neighborhoods, fn($n) => $n['total_score'] < 40)); ?></div>
                <div class="stat-label">أحياء تحتاج تحسين</div>
            </div>
        </div>
    </div>

    <!-- الجدول -->
    <div class="table-container">
        <div class="table-responsive">
            <table class="table ranking-table mb-0">
                <thead>
                    <tr>
                        <th class="text-center" width="80">الترتيب</th>
                        <th>الحي</th>
                        <th class="text-center">السكان</th>
                        <th class="text-center">مؤشر البلاغات</th>
                        <th class="text-center">مؤشر الحدائق</th>
                        <th class="text-center">مؤشر البنية التحتية</th>
                        <th class="text-center">المؤشر الكلي</th>
                        <th class="text-center">التفاصيل</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($neighborhoods as $index => $neighborhood): ?>
                        <?php
                        $category = getIndexCategory($neighborhood['total_score']);
                        $rank = $index + 1;
                        ?>
                        <tr class="<?php echo $rank <= 3 ? 'table-' . ($rank === 1 ? 'warning' : 'secondary') : ''; ?>">
                            <td class="text-center">
                                <?php if ($rank === 1): ?>
                                    <span class="rank-badge gold">
                                        <i class="fas fa-trophy"></i>
                                    </span>
                                <?php elseif ($rank === 2): ?>
                                    <span class="rank-badge silver">
                                        <i class="fas fa-medal"></i>
                                    </span>
                                <?php elseif ($rank === 3): ?>
                                    <span class="rank-badge bronze">
                                        <i class="fas fa-medal"></i>
                                    </span>
                                <?php else: ?>
                                    <span class="rank-badge default"><?php echo $rank; ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div>
                                        <strong><?php echo $neighborhood['name']; ?></strong>
                                        <?php if ($neighborhood['name_en']): ?>
                                            <small class="text-muted d-block"><?php echo $neighborhood['name_en']; ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php echo number_format($neighborhood['population']); ?>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="progress flex-grow-1 me-2" style="height: 6px; max-width: 80px;">
                                        <div class="progress-bar" role="progressbar"
                                             style="width: <?php echo $neighborhood['reports_score']; ?>%;
                                                    background: <?php echo getScoreColor($neighborhood['reports_score']); ?>"></div>
                                    </div>
                                    <span class="fw-bold" style="color: <?php echo getScoreColor($neighborhood['reports_score']); ?>">
                                        <?php echo number_format($neighborhood['reports_score'], 0); ?>
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="progress flex-grow-1 me-2" style="height: 6px; max-width: 80px;">
                                        <div class="progress-bar" role="progressbar"
                                             style="width: <?php echo $neighborhood['parks_score']; ?>%;
                                                    background: <?php echo getScoreColor($neighborhood['parks_score']); ?>"></div>
                                    </div>
                                    <span class="fw-bold" style="color: <?php echo getScoreColor($neighborhood['parks_score']); ?>">
                                        <?php echo number_format($neighborhood['parks_score'], 0); ?>
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="progress flex-grow-1 me-2" style="height: 6px; max-width: 80px;">
                                        <div class="progress-bar" role="progressbar"
                                             style="width: <?php echo $neighborhood['infrastructure_score']; ?>%;
                                                    background: <?php echo getScoreColor($neighborhood['infrastructure_score']); ?>"></div>
                                    </div>
                                    <span class="fw-bold" style="color: <?php echo getScoreColor($neighborhood['infrastructure_score']); ?>">
                                        <?php echo number_format($neighborhood['infrastructure_score'], 0); ?>
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="quality-indicator <?php echo $category['class']; ?> me-2">
                                        <?php echo number_format($neighborhood['total_score'], 1); ?>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <a href="neighborhood-detail.php?id=<?php echo $neighborhood['id']; ?>"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- الرسم البياني -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="chart-container">
                <h4 class="mb-4">
                    <i class="fas fa-chart-bar me-2 text-primary"></i>
                    مقارنة المؤشرات
                </h4>
                <canvas id="comparisonChart" height="100"></canvas>
            </div>
        </div>
    </div>
</section>

<?php
$labels = json_encode(array_column($neighborhoods, 'name'));
$reportsScores = json_encode(array_column($neighborhoods, 'reports_score'));
$parksScores = json_encode(array_column($neighborhoods, 'parks_score'));
$infraScores = json_encode(array_column($neighborhoods, 'infrastructure_score'));
$totalScores = json_encode(array_column($neighborhoods, 'total_score'));

$extraScripts = '
<script src="assets/js/charts.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById("comparisonChart");
    if (ctx) {
        new Chart(ctx, {
            type: "bar",
            data: {
                labels: ' . $labels . ',
                datasets: [
                    {
                        label: "مؤشر البلاغات",
                        data: ' . $reportsScores . ',
                        backgroundColor: "#22c55e",
                        borderRadius: 4
                    },
                    {
                        label: "مؤشر الحدائق",
                        data: ' . $parksScores . ',
                        backgroundColor: "#eab308",
                        borderRadius: 4
                    },
                    {
                        label: "مؤشر البنية التحتية",
                        data: ' . $infraScores . ',
                        backgroundColor: "#f97316",
                        borderRadius: 4
                    },
                    {
                        label: "المؤشر الكلي",
                        data: ' . $totalScores . ',
                        backgroundColor: "#2563eb",
                        borderRadius: 4
                    }
                ]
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
