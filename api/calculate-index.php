<?php
/**
 * API - حساب المؤشر
 * نظام التصنيف الذكي لأحياء منطقة حائل
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    require_once '../includes/db.php';
    require_once '../includes/functions.php';

    // Get neighborhood ID from request (optional - if not provided, calculate all)
    $neighborhoodId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($neighborhoodId > 0) {
        // Calculate for specific neighborhood
        $index = calculateQualityIndex($neighborhoodId);
        $neighborhood = getNeighborhoodById($neighborhoodId);

        echo json_encode([
            'success' => true,
            'message' => 'تم حساب المؤشر بنجاح',
            'data' => [
                'neighborhood_id' => $neighborhoodId,
                'neighborhood_name' => $neighborhood['name'],
                'reports_score' => $index['reports_score'],
                'parks_score' => $index['parks_score'],
                'infrastructure_score' => $index['infrastructure_score'],
                'total_score' => $index['total_score'],
                'category' => getIndexCategory($index['total_score'])['class'],
                'category_label' => getIndexCategory($index['total_score'])['label']
            ]
        ]);
    } else {
        // Calculate for all neighborhoods
        $results = calculateAllQualityIndexes();

        $data = [];
        foreach ($results as $id => $index) {
            $neighborhood = getNeighborhoodById($id);
            $data[] = [
                'neighborhood_id' => $id,
                'neighborhood_name' => $neighborhood['name'],
                'reports_score' => $index['reports_score'],
                'parks_score' => $index['parks_score'],
                'infrastructure_score' => $index['infrastructure_score'],
                'total_score' => $index['total_score'],
                'category' => getIndexCategory($index['total_score'])['class'],
                'category_label' => getIndexCategory($index['total_score'])['label']
            ];
        }

        // Sort by total score descending
        usort($data, function($a, $b) {
            return $b['total_score'] <=> $a['total_score'];
        });

        echo json_encode([
            'success' => true,
            'message' => 'تم حساب مؤشرات جميع الأحياء بنجاح',
            'data' => $data,
            'count' => count($data),
            'average_total_score' => count($data) > 0 ? array_sum(array_column($data, 'total_score')) / count($data) : 0
        ]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'حدث خطأ في حساب المؤشر',
        'error' => $e->getMessage()
    ]);
}
