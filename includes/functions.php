<?php
/**
 * الدوال والوظائف المشتركة
 * نظام التصنيف الذكي لأحياء منطقة حائل
 */

require_once __DIR__ . '/db.php';

/**
 * دالة لتحويل التاريخ من الصيغة الإنجليزية إلى العربية
 */
function formatArabicDate($date) {
    $months = [
        '01' => 'يناير', '02' => 'فبراير', '03' => 'مارس',
        '04' => 'أبريل', '05' => 'مايو', '06' => 'يونيو',
        '07' => 'يوليو', '08' => 'أغسطس', '09' => 'سبتمبر',
        '10' => 'أكتوبر', '11' => 'نوفمبر', '12' => 'ديسمبر'
    ];

    $timestamp = strtotime($date);
    $day = date('d', $timestamp);
    $month = date('m', $timestamp);
    $year = date('Y', $timestamp);

    return "$day " . $months[$month] . " $year";
}

/**
 * دالة لتنسيق التاريخ والوقت
 */
function formatDateTime($date) {
    return formatArabicDate($date) . ' الساعة ' . date('H:i', strtotime($date));
}

/**
 * دالة للحصول على اسم الحي
 */
function getNeighborhoodName($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT name FROM neighborhoods WHERE id = ?");
    $stmt->execute([$id]);
    $result = $stmt->fetch();
    return $result ? $result['name'] : 'غير معروف';
}

/**
 * دالة للحصول على جميع الأحياء
 */
function getAllNeighborhoods() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM neighborhoods ORDER BY name");
    return $stmt->fetchAll();
}

/**
 * دالة للحصول على بيانات حي معين
 */
function getNeighborhoodById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM neighborhoods WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * دالة لحساب مؤشر جودة الحياة لحي معين
 * المعادلة:
 * مؤشر جودة الحياة = (نسبة رضا البلاغات × 0.40) + (مؤشر الحدائق × 0.30) + (مؤشر البنية التحتية × 0.30)
 */
function calculateQualityIndex($neighborhoodId) {
    global $pdo;

    // 1. حساب نسبة رضا البلاغات
    $stmt = $pdo->prepare("
        SELECT
            COUNT(*) as total,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
        FROM reports
        WHERE neighborhood_id = ?
    ");
    $stmt->execute([$neighborhoodId]);
    $reports = $stmt->fetch();

    $reportsScore = 0;
    if ($reports['total'] > 0) {
        $reportsScore = ($reports['completed'] / $reports['total']) * 100;
    }

    // 2. حساب مؤشر الحدائق (المساحة لكل 1000 نسمة)
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(area_m2), 0) as total_area
        FROM parks
        WHERE neighborhood_id = ? AND status = 'active'
    ");
    $stmt->execute([$neighborhoodId]);
    $parksData = $stmt->fetch();

    // الحصول على عدد السكان من جدول الأحياء
    $stmt = $pdo->prepare("SELECT population FROM neighborhoods WHERE id = ?");
    $stmt->execute([$neighborhoodId]);
    $neighborhood = $stmt->fetch();

    $parksScore = 0;
    if ($parksData && $neighborhood && $neighborhood['population'] > 0) {
        $totalArea = $parksData['total_area'];
        $population = $neighborhood['population'];
        // المساحة لكل 1000 نسمة
        $areaPerCapita = ($totalArea / $population) * 1000;
        // تحويل إلى نسبة مئوية (الهدف: 5 م² لكل 1000 نسمة = 100%)
        $parksScore = min(100, ($areaPerCapita / 5) * 100);
    }

    // 3. حساب مؤشر البنية التحتية (نسبة أعمدة الإنارة العاملة)
    $stmt = $pdo->prepare("
        SELECT total_poles, working_poles
        FROM infrastructure
        WHERE neighborhood_id = ?
    ");
    $stmt->execute([$neighborhoodId]);
    $infra = $stmt->fetch();

    $infraScore = 0;
    if ($infra && $infra['total_poles'] > 0) {
        $infraScore = ($infra['working_poles'] / $infra['total_poles']) * 100;
    }

    // 4. حساب المؤشر الكلي
    $totalScore = ($reportsScore * 0.40) + ($parksScore * 0.30) + ($infraScore * 0.30);

    // 5. تحديث جدول المؤشرات
    $stmt = $pdo->prepare("
        INSERT INTO quality_index (neighborhood_id, reports_score, parks_score, infrastructure_score, total_score)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            reports_score = VALUES(reports_score),
            parks_score = VALUES(parks_score),
            infrastructure_score = VALUES(infrastructure_score),
            total_score = VALUES(total_score),
            calculated_at = CURRENT_TIMESTAMP
    ");
    $stmt->execute([$neighborhoodId, $reportsScore, $parksScore, $infraScore, $totalScore]);

    return [
        'reports_score' => round($reportsScore, 2),
        'parks_score' => round($parksScore, 2),
        'infrastructure_score' => round($infraScore, 2),
        'total_score' => round($totalScore, 2)
    ];
}

/**
 * دالة لحساب مؤشر جودة الحياة لجميع الأحياء
 */
function calculateAllQualityIndexes() {
    $neighborhoods = getAllNeighborhoods();
    $results = [];

    foreach ($neighborhoods as $neighborhood) {
        $results[$neighborhood['id']] = calculateQualityIndex($neighborhood['id']);
    }

    return $results;
}

/**
 * دالة للحصول على المؤشر المحسوب لحي معين
 * إذا لم يكن المؤشر محسوباً، يتم حسابه تلقائياً
 */
function getQualityIndex($neighborhoodId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM quality_index WHERE neighborhood_id = ?");
    $stmt->execute([$neighborhoodId]);
    $result = $stmt->fetch();

    // إذا لم يكن هناك مؤشر محسوب، احسبه الآن
    if (!$result) {
        return calculateQualityIndex($neighborhoodId);
    }

    return $result;
}

/**
 * دالة للحصول على جميع المؤشرات مع معلومات الأحياء
 */
function getAllQualityIndexes() {
    global $pdo;
    $stmt = $pdo->query("
        SELECT
            n.*,
            qi.reports_score,
            qi.parks_score,
            qi.infrastructure_score,
            qi.total_score,
            qi.calculated_at,
            (SELECT COUNT(*) FROM reports WHERE neighborhood_id = n.id) as total_reports,
            (SELECT COUNT(*) FROM reports WHERE neighborhood_id = n.id AND status = 'completed') as completed_reports,
            (SELECT COUNT(*) FROM parks WHERE neighborhood_id = n.id) as total_parks,
            (SELECT SUM(area_m2) FROM parks WHERE neighborhood_id = n.id) as total_parks_area
        FROM neighborhoods n
        LEFT JOIN quality_index qi ON n.id = qi.neighborhood_id
        ORDER BY qi.total_score DESC
    ");
    return $stmt->fetchAll();
}

/**
 * دالة لتحديد فئة المؤشر
 */
function getIndexCategory($score) {
    if ($score >= 80) {
        return ['class' => 'excellent', 'label' => 'ممتاز', 'color' => '#22c55e'];
    } elseif ($score >= 60) {
        return ['class' => 'good', 'label' => 'جيد', 'color' => '#eab308'];
    } elseif ($score >= 40) {
        return ['class' => 'medium', 'label' => 'متوسط', 'color' => '#f97316'];
    } else {
        return ['class' => 'needs-improvement', 'label' => 'يحتاج تحسين', 'color' => '#ef4444'];
    }
}

/**
 * دالة للحصول على إحصائيات عامة
 */
function getDashboardStats() {
    global $pdo;

    $stats = [];

    // عدد الأحياء
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM neighborhoods");
    $stats['neighborhoods'] = $stmt->fetch()['count'];

    // عدد البلاغات
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM reports");
    $stats['reports'] = $stmt->fetch()['count'];

    // البلاغات المعلقة
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM reports WHERE status = 'pending'");
    $stats['pending_reports'] = $stmt->fetch()['count'];

    // البلاغات المنجزة
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM reports WHERE status = 'completed'");
    $stats['completed_reports'] = $stmt->fetch()['count'];

    // عدد الحدائق
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM parks");
    $stats['parks'] = $stmt->fetch()['count'];

    // المتوسط العام للمؤشر
    $stmt = $pdo->query("SELECT AVG(total_score) as avg FROM quality_index");
    $stats['avg_score'] = round($stmt->fetch()['avg'], 2);

    return $stats;
}

/**
 * دالة لتسجيل نشاط المستخدم
 */
function logActivity($userId, $action, $details = '') {
    global $pdo;
    $stmt = $pdo->prepare("
        INSERT INTO activity_logs (user_id, action, details, ip_address, user_agent)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $userId,
        $action,
        $details,
        $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
    ]);
}

/**
 * دالة للتحقق من صحة البريد الإلكتروني
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * دالة لتشفير كلمة المرور
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * دالة للتحقق من كلمة المرور
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * دالة لإعادة التوجيه
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * دالة لعرض رسالة النجاح
 */
function setSuccessMessage($message) {
    $_SESSION['success'] = $message;
}

/**
 * دالة لعرض رسالة الخطأ
 */
function setErrorMessage($message) {
    $_SESSION['error'] = $message;
}

/**
 * دالة للحصول على رسالة النجاح وعرضها
 */
function getSuccessMessage() {
    if (isset($_SESSION['success'])) {
        $message = $_SESSION['success'];
        unset($_SESSION['success']);
        return $message;
    }
    return '';
}

/**
 * دالة للحصول على رسالة الخطأ وعرضها
 */
function getErrorMessage() {
    if (isset($_SESSION['error'])) {
        $message = $_SESSION['error'];
        unset($_SESSION['error']);
        return $message;
    }
    return '';
}

/**
 * دالة لتنظيف المدخلات
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * دالة لإنشاء جدول HTML
 */
function createTable($headers, $rows, $class = '') {
    $html = '<table class="table ' . $class . '">';
    $html .= '<thead><tr>';
    foreach ($headers as $header) {
        $html .= '<th>' . $header . '</th>';
    }
    $html .= '</tr></thead><tbody>';

    foreach ($rows as $row) {
        $html .= '<tr>';
        foreach ($row as $cell) {
            $html .= '<td>' . $cell . '</td>';
        }
        $html .= '</tr>';
    }

    $html .= '</tbody></table>';
    return $html;
}

/**
 * دالة للحصول على لون المؤشر
 */
function getScoreColor($score) {
    if ($score >= 80) return '#22c55e';
    if ($score >= 60) return '#eab308';
    if ($score >= 40) return '#f97316';
    return '#ef4444';
}

/**
 * دالة للحصول على أيقونة المؤشر
 */
function getScoreIcon($score) {
    if ($score >= 80) return '<i class="fas fa-star text-success"></i>';
    if ($score >= 60) return '<i class="fas fa-thumbs-up text-warning"></i>';
    if ($score >= 40) return '<i class="fas fa-exclamation-circle text-orange"></i>';
    return '<i class="fas fa-exclamation-triangle text-danger"></i>';
}
