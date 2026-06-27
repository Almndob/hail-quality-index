<?php
/**
 * صفحة عن النظام
 * نظام التصنيف الذكي لأحياء منطقة حائل
 */

$pageTitle = 'عن النظام';
require_once 'includes/header.php';
?>

<!-- رأس الصفحة -->
<section class="detail-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="mb-3">
                    <i class="fas fa-info-circle me-2"></i>
                    عن نظام مؤشر جودة الحياة
                </h1>
                <p class="mb-0">
                    نظام ذكي لتقييم جودة الحياة في أحياء منطقة حائل
                </p>
            </div>
        </div>
    </div>
</section>

<!-- المحتوى -->
<section class="container mb-5">
    <!-- المقدمة -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto">
            <div class="chart-container text-center">
                <h3 class="mb-4">
                    <i class="fas fa-bullseye me-2 text-primary"></i>
                    هدف المشروع
                </h3>
                <p class="lead text-muted">
                    يهدف هذا النظام إلى توفير معيار رقمي واضح لتقييم جودة الحياة في أحياء منطقة حائل،
                    مما يدعم اتخاذ القرار الفعال لتحسين الخدمات وتوزيع المشاريع بشكل عادل ومستهدف.
                </p>
            </div>
        </div>
    </div>

    <!-- المشكلة والحل -->
    <div class="row mb-5">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="chart-container h-100">
                <div class="text-center mb-4">
                    <div class="status-icon needs-improvement mx-auto">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h4 class="mt-3">المشكلة</h4>
                </div>
                <p class="text-muted">
                    تتمثل المشكلة الرئيسية في عدم وجود معيار واضح وموضوعي لتحديد مستوى الأحياء الأكثر احتياجًا
                    في منطقة حائل. هذا النقص في المعيار يصعّب على أمانة حائل ترتيب الأولويات وتوزيع الموارد
                    والمشاريع الخدمية بكفاءة، مما قد يؤدي إلى تفاوت في مستوى الخدمات بين الأحياء.
                </p>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="chart-container h-100">
                <div class="text-center mb-4">
                    <div class="status-icon excellent mx-auto">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4 class="mt-3">الحل المقترح</h4>
                </div>
                <p class="text-muted">
                    قمنا بتطوير نظام ذكي يجمع ويحلل البيانات الخدمية المتاحة من أمانة حائل (مثل البلاغات،
                    الخدمات المتوفرة، وحالة البنية التحتية). بناءً على هذا التحليل، يقوم النظام بإصدار
                    مؤشر رقمي لجودة الحياة لكل حي، مما يوفر تقييمًا موضوعيًا وموحدًا.
                </p>
            </div>
        </div>
    </div>

    <!-- الفوائد -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="chart-container">
                <h3 class="mb-4 text-center">
                    <i class="fas fa-gift me-2 text-primary"></i>
                    فوائد النظام لأمانة حائل
                </h3>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="text-center p-4 border rounded">
                            <div class="stat-icon mb-3">
                                <i class="fas fa-chart-line text-primary"></i>
                            </div>
                            <h5>دعم اتخاذ القرار</h5>
                            <p class="text-muted small mb-0">
                                يوفر بيانات واضحة ومؤشرات رقمية تساعد المسؤولين في اتخاذ قرارات مستنيرة بشأن تخصيص الموارد
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="text-center p-4 border rounded">
                            <div class="stat-icon mb-3">
                                <i class="fas fa-balance-scale text-success"></i>
                            </div>
                            <h5>تحسين توزيع المشاريع</h5>
                            <p class="text-muted small mb-0">
                                يضمن توجيه المشاريع والخدمات إلى الأحياء التي تحتاجها فعليًا بناءً على مؤشرات الأداء
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="text-center p-4 border rounded">
                            <div class="stat-icon mb-3">
                                <i class="fas fa-eye text-warning"></i>
                            </div>
                            <h5>رفع مستوى الشفافية</h5>
                            <p class="text-muted small mb-0">
                                يقدم تقييمًا موضوعيًا يمكن للجميع الاطلاع عليه، مما يعزز الثقة والشفافية
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="text-center p-4 border rounded">
                            <div class="stat-icon mb-3">
                                <i class="fas fa-digital-tachograph text-info"></i>
                            </div>
                            <h5>المساهمة في التحول الرقمي</h5>
                            <p class="text-muted small mb-0">
                                يدعم جهود الأمانة في تبني الحلول الرقمية لتحسين الأداء والخدمات
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- الخوارزمية -->
    <div class="row mb-5">
        <div class="col-lg-10 mx-auto">
            <div class="chart-container">
                <h3 class="mb-4 text-center">
                    <i class="fas fa-calculator me-2 text-primary"></i>
                    الخوارزمية المقترحة لحساب المؤشر
                </h3>

                <!-- معادلة المؤشر -->
                <div class="alert alert-primary text-center mb-4">
                    <h4 class="mb-0">
                        مؤشر جودة الحياة = (نسبة رضا البلاغات × 0.40) + (مؤشر الحدائق × 0.30) + (مؤشر البنية التحتية × 0.30)
                    </h4>
                </div>

                <!-- المؤشرات الفرعية -->
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="p-4 bg-excellent rounded h-100">
                            <h5 class="mb-3">
                                <i class="fas fa-file-alt me-2"></i>
                                مؤشر البلاغات (40%)
                            </h5>
                            <p class="mb-2 text-muted small">
                                يُحسب بناءً على كفاءة التعامل مع البلاغات في الحي:
                            </p>
                            <code class="d-block p-2 bg-white rounded">
                                نسبة رضا البلاغات = (البلاغات المنجزة / إجمالي البلاغات) × 100
                            </code>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-4 bg-good rounded h-100">
                            <h5 class="mb-3">
                                <i class="fas fa-tree me-2"></i>
                                مؤشر الحدائق (30%)
                            </h5>
                            <p class="mb-2 text-muted small">
                                يعكس توفر المساحات الخضراء والترفيهية:
                            </p>
                            <code class="d-block p-2 bg-white rounded">
                                مؤشر الحدائق = (المساحة الكلية / عدد السكان) × معامل التحويل
                            </code>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-4 bg-medium rounded h-100">
                            <h5 class="mb-3">
                                <i class="fas fa-lightbulb me-2"></i>
                                مؤشر البنية التحتية (30%)
                            </h5>
                            <p class="mb-2 text-muted small">
                                يقيس جودة البنية التحتية (الإنارة):
                            </p>
                            <code class="d-block p-2 bg-white rounded">
                                مؤشر البنية التحتية = (أعمدة الإنارة العاملة / إجمالي الأعمدة) × 100
                            </code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- دليل الألوان -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto">
            <div class="chart-container">
                <h3 class="mb-4 text-center">
                    <i class="fas fa-palette me-2 text-primary"></i>
                    دليل الألوان
                </h3>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-excellent rounded">
                            <div class="me-3">
                                <div style="width: 40px; height: 40px; background: #22c55e; border-radius: 50%;"></div>
                            </div>
                            <div>
                                <h5 class="mb-1 text-success">ممتاز (80-100)</h5>
                                <p class="mb-0 text-muted small">حي يتمتع بأعلى مستوى من جودة الحياة</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-good rounded">
                            <div class="me-3">
                                <div style="width: 40px; height: 40px; background: #eab308; border-radius: 50%;"></div>
                            </div>
                            <div>
                                <h5 class="mb-1 text-warning">جيد (60-79)</h5>
                                <p class="mb-0 text-muted small">حي بمستوى جيد من جودة الحياة</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-medium rounded">
                            <div class="me-3">
                                <div style="width: 40px; height: 40px; background: #f97316; border-radius: 50%;"></div>
                            </div>
                            <div>
                                <h5 class="mb-1" style="color: #f97316;">متوسط (40-59)</h5>
                                <p class="mb-0 text-muted small">حي يحتاج بعض التحسينات</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-needs-improvement rounded">
                            <div class="me-3">
                                <div style="width: 40px; height: 40px; background: #ef4444; border-radius: 50%;"></div>
                            </div>
                            <div>
                                <h5 class="mb-1 text-danger">يحتاج تحسين (0-39)</h5>
                                <p class="mb-0 text-muted small">حي يستوجب اهتماماً فورياً</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- تقنيات النظام -->
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="chart-container">
                <h3 class="mb-4 text-center">
                    <i class="fas fa-cogs me-2 text-primary"></i>
                    التقنيات المستخدمة
                </h3>
                <div class="row g-4 text-center">
                    <div class="col-6 col-md-3">
                        <div class="p-3 border rounded">
                            <i class="fab fa-php fa-2x text-primary mb-2"></i>
                            <div class="small">PHP</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 border rounded">
                            <i class="fas fa-database fa-2x text-info mb-2"></i>
                            <div class="small">MySQL</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 border rounded">
                            <i class="fab fa-js-square fa-2x text-warning mb-2"></i>
                            <div class="small">JavaScript</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 border rounded">
                            <i class="fas fa-leaf fa-2x text-success mb-2"></i>
                            <div class="small">Leaflet.js</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 border rounded">
                            <i class="fas fa-chart-bar fa-2x text-danger mb-2"></i>
                            <div class="small">Chart.js</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 border rounded">
                            <i class="fab fa-css3-alt fa-2x text-primary mb-2"></i>
                            <div class="small">CSS3</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 border rounded">
                            <i class="fab fa-bootstrap fa-2x text-purple mb-2"></i>
                            <div class="small">Bootstrap</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 border rounded">
                            <i class="fas fa-mobile-alt fa-2x text-secondary mb-2"></i>
                            <div class="small">Responsive</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
