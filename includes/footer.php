    </main>

    <!-- التذييل -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3 mb-md-0">
                    <h5 class="mb-3">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        مؤشر جودة الحياة - حائل
                    </h5>
                    <p class="text-light mb-0">
                        نظام ذكي لتقييم جودة الحياة في أحياء منطقة حائل
                    </p>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <h6 class="mb-3">روابط سريعة</h6>
                    <ul class="list-unstyled">
                      <li><a href="index.php" class="text-light text-decoration-none">الصفحة الرئيسية</a></li>
                      <li><a href="about.php" class="text-light text-decoration-none">عن النظام</a></li>
                      <li><a href="neighborhoods.php" class="text-light text-decoration-none">الأحياء</a></li>
                       <li><a href="ranking.php" class="text-light text-decoration-none">الترتيب</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="mb-3">تواصل معنا</h6>
                    <ul class="list-unstyled text-light">
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            016/XXX-XXXX
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            info@hail.gov.sa
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt me-2"></i>
                            منطقة حائل، المملكة العربية السعودية
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-3 border-secondary">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="text-light mb-0 small">
                        جميع الحقوق محفوظة © <?php echo date('Y'); ?> - أمانة منطقة حائل
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="text-light mx-2"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-light mx-2"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-light mx-2"><i class="fab fa-snapchat fa-lg"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>

    <?php if (isset($extraScripts)): ?>
        <?php echo $extraScripts; ?>
    <?php endif; ?>
</body>
</html>
