<?php
/**
 * API - جلب بيانات الأحياء
 * نظام التصنيف الذكي لأحياء منطقة حائل
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    require_once '../includes/db.php';
    require_once '../includes/functions.php';

    // Get all neighborhoods with quality index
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

    $neighborhoods = $stmt->fetchAll();

    $data = array_map(function($n) {
        return [
            'id' => (int)$n['id'],
            'name' => $n['name'],
            'name_en' => $n['name_en'],
            'area_km2' => (float)$n['area_km2'],
            'population' => (int)$n['population'],
            'latitude' => (float)$n['latitude'],
            'longitude' => (float)$n['longitude'],
            'description' => $n['description'],
            'reports_score' => (float)($n['reports_score'] ?? 0),
            'parks_score' => (float)($n['parks_score'] ?? 0),
            'infrastructure_score' => (float)($n['infrastructure_score'] ?? 0),
            'total_score' => (float)($n['total_score'] ?? 0),
            'total_reports' => (int)($n['total_reports'] ?? 0),
            'completed_reports' => (int)($n['completed_reports'] ?? 0),
            'total_parks' => (int)($n['total_parks'] ?? 0),
            'total_parks_area' => (float)($n['total_parks_area'] ?? 0),
            'category' => getIndexCategory($n['total_score'] ?? 0)['class'],
            'category_label' => getIndexCategory($n['total_score'] ?? 0)['label'],
            'category_color' => getIndexCategory($n['total_score'] ?? 0)['color'],
            'calculated_at' => $n['calculated_at']
        ];
    }, $neighborhoods);

    echo json_encode([
        'success' => true,
        'data' => $data,
        'count' => count($data)
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'حدث خطأ في جلب البيانات',
        'error' => $e->getMessage()
    ]);
}
