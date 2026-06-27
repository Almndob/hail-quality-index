<?php
/**
 * صفحة قائمة الأحياء
 * نظام التصنيف الذكي لأحياء منطقة حائل
 */

$pageTitle = 'الأحياء';
require_once 'includes/header.php';

$neighborhoods = getAllQualityIndexes();
?>

<!-- رأس الصفحة -->
<section class="detail-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="mb-3">
                    <i class="fas fa-building me-2"></i>
                    أحياء منطقة حائل
                </h1>
                <p class="mb-0">
                    <?php echo count($neighborhoods); ?> حي موزع في منطقة حائل
                </p>
            </div>
        </div>
    </div>
</section>

<!-- المحتوى -->
<section class="container mb-5">
    <!-- البحث والفلترة -->
    <div class="filter-section">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">بحث بالاسم</label>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" id="searchInput" placeholder="ابحث عن حي...">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label">تصفية حسب المؤشر</label>
                <select class="form-select" id="filterScore">
                    <option value="">الكل</option>
                    <option value="excellent">ممتاز</option>
                    <option value="good">جيد</option>
                    <option value="medium">متوسط</option>
                    <option value="needs-improvement">يحتاج تحسين</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">ترتيب حسب</label>
                <select class="form-select" id="sortBy">
                    <option value="name">الاسم</option>
                    <option value="total_score">المؤشر</option>
                    <option value="population">عدد السكان</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-primary w-100" onclick="resetFilters()">
                    <i class="fas fa-redo me-1"></i>
                    إعادة تعيين
                </button>
            </div>
        </div>
    </div>

    <!-- عدد النتائج -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">
            عرض <span id="resultCount"><?php echo count($neighborhoods); ?></span> حي
        </p>
    </div>

    <!-- قائمة الأحياء -->
    <div class="row g-4" id="neighborhoodsGrid">
        <?php foreach ($neighborhoods as $neighborhood): ?>
            <?php $category = getIndexCategory($neighborhood['total_score']); ?>
            <div class="col-md-6 col-lg-4 neighborhood-item"
                 data-name="<?php echo $neighborhood['name']; ?>"
                 data-category="<?php echo $category['class']; ?>"
                 data-score="<?php echo $neighborhood['total_score']; ?>"
                 data-population="<?php echo $neighborhood['population']; ?>">
                <div class="neighborhood-card">
                    <div class="card-header">
                        <h5 class="mb-0"><?php echo $neighborhood['name']; ?></h5>
                        <span class="quality-indicator <?php echo $category['class']; ?>">
                            <?php echo $category['label']; ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="mb-2">
                                    <span class="quality-score" style="color: <?php echo $category['color']; ?>">
                                        <?php echo number_format($neighborhood['total_score'], 1); ?>
                                    </span>
                                    <span class="text-muted small">/100</span>
                                </div>
                                <small class="text-muted">المؤشر العام</small>
                            </div>
                            <div class="col-4">
                                <div class="mb-2">
                                    <strong><?php echo number_format($neighborhood['population']); ?></strong>
                                </div>
                                <small class="text-muted">عدد السكان</small>
                            </div>
                            <div class="col-4">
                                <div class="mb-2">
                                    <strong><?php echo $neighborhood['total_parks']; ?></strong>
                                </div>
                                <small class="text-muted">الحدائق</small>
                            </div>
                        </div>
                        <hr>
                        <div class="row small text-muted">
                            <div class="col-6">
                                <i class="fas fa-file-alt me-1"></i>
                                البلاغات: <?php echo $neighborhood['completed_reports']; ?>/<?php echo $neighborhood['total_reports']; ?>
                            </div>
                            <div class="col-6">
                                <i class="fas fa-expand-arrows-alt me-1"></i>
                                المساحة: <?php echo number_format($neighborhood['area_km2'], 1); ?> كم²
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

    <!-- حالة فارغة -->
    <div class="text-center py-5 d-none" id="emptyState">
        <i class="fas fa-search fa-3x text-muted mb-3"></i>
        <h4 class="text-muted">لا توجد نتائج</h4>
        <p class="text-muted">جرّب تغيير معايير البحث</p>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // البحث
    document.getElementById('searchInput').addEventListener('keyup', function() {
        filterNeighborhoods();
    });

    // الفلترة
    document.getElementById('filterScore').addEventListener('change', function() {
        filterNeighborhoods();
    });

    // الترتيب
    document.getElementById('sortBy').addEventListener('change', function() {
        sortNeighborhoods(this.value);
    });
});

function filterNeighborhoods() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const categoryFilter = document.getElementById('filterScore').value;
    const items = document.querySelectorAll('.neighborhood-item');
    let visibleCount = 0;

    items.forEach(item => {
        const name = item.dataset.name.toLowerCase();
        const category = item.dataset.category;
        const matchesSearch = name.includes(searchTerm);
        const matchesCategory = !categoryFilter || category === categoryFilter;

        if (matchesSearch && matchesCategory) {
            item.style.display = '';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });

    document.getElementById('resultCount').textContent = visibleCount;
    document.getElementById('emptyState').classList.toggle('d-none', visibleCount > 0);
}

function sortNeighborhoods(sortBy) {
    const grid = document.getElementById('neighborhoodsGrid');
    const items = Array.from(document.querySelectorAll('.neighborhood-item'));

    items.sort((a, b) => {
        if (sortBy === 'name') {
            return a.dataset.name.localeCompare(b.dataset.name, 'ar');
        } else if (sortBy === 'total_score') {
            return parseFloat(b.dataset.score) - parseFloat(a.dataset.score);
        } else if (sortBy === 'population') {
            return parseInt(b.dataset.population) - parseInt(a.dataset.population);
        }
    });

    items.forEach(item => grid.appendChild(item));
}

function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('filterScore').value = '';
    document.getElementById('sortBy').value = 'name';
    filterNeighborhoods();
}
</script>

<?php require_once 'includes/footer.php'; ?>
