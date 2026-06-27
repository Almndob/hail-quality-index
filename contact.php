<?php
/**
 * صفحة تواصل معنا
 * نظام التصنيف الذكي لأحياء منطقة حائل
 */

$pageTitle = 'تواصل معنا';
require_once 'includes/header.php';

// معالجة نموذج الاتصال
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // التحقق من المدخلات
    if (empty($name)) {
        $errors['name'] = 'يرجى إدخال الاسم';
    }

    if (empty($email)) {
        $errors['email'] = 'يرجى إدخال البريد الإلكتروني';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'يرجى إدخال بريد إلكتروني صحيح';
    }

    if (empty($subject)) {
        $errors['subject'] = 'يرجى إدخال الموضوع';
    }

    if (empty($message)) {
        $errors['message'] = 'يرجى إدخال الرسالة';
    }

    // إذا لم يكن هناك أخطاء
    if (empty($errors)) {
        // هنا يمكن إضافة كود إرسال البريد الإلكتروني أو حفظ الرسالة في قاعدة البيانات
        $success = true;
    }
}
?>

<!-- رأس الصفحة -->
<section class="detail-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="mb-3">
                    <i class="fas fa-envelope me-2"></i>
                    تواصل معنا
                </h1>
                <p class="mb-0">
                    نرحب بتواصلكم واستفساراتكم
                </p>
            </div>
        </div>
    </div>
</section>

<!-- المحتوى -->
<section class="container mb-5">
    <div class="row">
        <!-- معلومات الاتصال -->
        <div class="col-lg-5 mb-4 mb-lg-0">
            <div class="contact-info h-100">
                <h4 class="mb-4">
                    <i class="fas fa-info-circle me-2"></i>
                    معلومات التواصل
                </h4>

                <div class="contact-info-item">
                    <i class="fas fa-map-marker-alt fa-2x"></i>
                    <div>
                        <h6 class="mb-1">العنوان</h6>
                        <p class="mb-0 text-white-50">
                            أمانة منطقة حائل<br>
                            حي الشرفية، حائل<br>
                            المملكة العربية السعودية
                        </p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <i class="fas fa-phone fa-2x"></i>
                    <div>
                        <h6 class="mb-1">الهاتف</h6>
                        <p class="mb-0 text-white-50">
                            016/XXX-XXXX
                        </p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <i class="fas fa-envelope fa-2x"></i>
                    <div>
                        <h6 class="mb-1">البريد الإلكتروني</h6>
                        <p class="mb-0 text-white-50">
                            info@hail.gov.sa
                        </p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <i class="fas fa-clock fa-2x"></i>
                    <div>
                        <h6 class="mb-1">ساعات العمل</h6>
                        <p class="mb-0 text-white-50">
                            الأحد - الخميس: 7:30 ص - 3:30 م
                        </p>
                    </div>
                </div>

                <hr class="border-white opacity-25">

                <h6 class="mb-3">تابعونا</h6>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white fs-4">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="text-white fs-4">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="text-white fs-4">
                        <i class="fab fa-snapchat-ghost"></i>
                    </a>
                    <a href="#" class="text-white fs-4">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- نموذج الاتصال -->
        <div class="col-lg-7">
            <div class="contact-form">
                <h4 class="mb-4">
                    <i class="fas fa-paper-plane me-2 text-primary"></i>
                    أرسل رسالتك
                </h4>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>تم إرسال رسالتك بنجاح!</strong>
                        <p class="mb-0 mt-2">شكراً لتواصلك معنا، سنقوم بالرد عليك في أقرب وقت ممكن.</p>
                    </div>
                <?php else: ?>
                    <form method="POST" action="" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                                <input type="text"
                                       class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>"
                                       id="name"
                                       name="name"
                                       value="<?php echo $_POST['name'] ?? ''; ?>"
                                       placeholder="أدخل اسمك الكامل"
                                       required>
                                <?php if (isset($errors['name'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                                <input type="email"
                                       class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                                       id="email"
                                       name="email"
                                       value="<?php echo $_POST['email'] ?? ''; ?>"
                                       placeholder="example@domain.com"
                                       required>
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <label for="subject" class="form-label">الموضوع <span class="text-danger">*</span></label>
                                <input type="text"
                                       class="form-control <?php echo isset($errors['subject']) ? 'is-invalid' : ''; ?>"
                                       id="subject"
                                       name="subject"
                                       value="<?php echo $_POST['subject'] ?? ''; ?>"
                                       placeholder="أدخل موضوع الرسالة"
                                       required>
                                <?php if (isset($errors['subject'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['subject']; ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label">الرسالة <span class="text-danger">*</span></label>
                                <textarea class="form-control <?php echo isset($errors['message']) ? 'is-invalid' : ''; ?>"
                                          id="message"
                                          name="message"
                                          rows="6"
                                          placeholder="اكتب رسالتك هنا..."
                                          required><?php echo $_POST['message'] ?? ''; ?></textarea>
                                <?php if (isset($errors['message'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['message']; ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="privacy" required>
                                    <label class="form-check-label" for="privacy">
                                        أوافق على <a href="#">سياسة الخصوصية</a> وأروط الاستخدام
                                    </label>
                                </div>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>
                                    إرسال الرسالة
                                </button>
                                <button type="reset" class="btn btn-outline-secondary btn-lg me-2">
                                    <i class="fas fa-redo me-2"></i>
                                    إعادة تعيين
                                </button>
                            </div>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- الأسئلة الشائعة -->
    <div class="row mt-5">
        <div class="col-lg-10 mx-auto">
            <div class="chart-container">
                <h4 class="mb-4 text-center">
                    <i class="fas fa-question-circle me-2 text-primary"></i>
                    الأسئلة الشائعة
                </h4>
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                كيف يتم حساب مؤشر جودة الحياة؟
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                يعتمد المؤشر على ثلاثة عوامل رئيسية: نسبة رضا البلاغات (40%)، مؤشر الحدائق (30%)، ومؤشر البنية التحتية (30%).
                                يتم جمع هذه العوامل لحساب مؤشر جودة الحياة لكل حي.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                كيف يمكنني الإبلاغ عن مشكلة في حيي؟
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                يمكنك التواصل مع أمانة منطقة حائل من خلال القنوات الرسمية المذكورة أعلاه أو زيارة مركز الخدمات لتقديم البلاغات.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                هل يمكنني الاطلاع على بيانات حي معين؟
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                نعم، يمكنك النقر على اسم أي حي في صفحة الأحياء أو الخريطة لعرض تفاصيله الكاملة بما في ذلك المؤشرات الفرعية والإحصائيات.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                كم مرة يتم تحديث المؤشرات؟
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                يتم تحديث المؤشرات بشكل دوري بناءً على البيانات الواردة من أمانة حائل. يمكنك الاطلاع على تاريخ آخر تحديث في صفحة تفاصيل كل حي.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
