<?php
/**
 * API - تحديث البيانات
 * نظام التصنيف الذكي لأحياء منطقة حائل
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    require_once '../includes/db.php';
    require_once '../includes/functions.php';

    // Get request data
    $input = json_decode(file_get_contents('php://input'), true);
    $method = $_SERVER['REQUEST_METHOD'];
    $table = isset($_GET['table']) ? sanitize($_GET['table']) : '';
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    switch ($method) {
        case 'POST':
            // Insert new record
            switch ($table) {
                case 'reports':
                    $stmt = $pdo->prepare("
                        INSERT INTO reports (neighborhood_id, report_type, description, priority, status)
                        VALUES (?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $input['neighborhood_id'],
                        $input['report_type'],
                        $input['description'] ?? '',
                        $input['priority'] ?? 'medium',
                        $input['status'] ?? 'pending'
                    ]);

                    echo json_encode([
                        'success' => true,
                        'message' => 'تم إضافة البلاغ بنجاح',
                        'id' => $pdo->lastInsertId()
                    ]);
                    break;

                case 'parks':
                    $stmt = $pdo->prepare("
                        INSERT INTO parks (neighborhood_id, name, area_m2, status)
                        VALUES (?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $input['neighborhood_id'],
                        $input['name'],
                        $input['area_m2'],
                        $input['status'] ?? 'active'
                    ]);

                    echo json_encode([
                        'success' => true,
                        'message' => 'تم إضافة الحديقة بنجاح',
                        'id' => $pdo->lastInsertId()
                    ]);
                    break;

                default:
                    http_response_code(400);
                    echo json_encode([
                        'success' => false,
                        'message' => 'نوع البيانات غير معروف'
                    ]);
            }
            break;

        case 'PUT':
            // Update existing record
            if (!$id) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'معرف السجل مطلوب'
                ]);
                exit;
            }

            switch ($table) {
                case 'reports':
                    $stmt = $pdo->prepare("
                        UPDATE reports
                        SET neighborhood_id = ?, report_type = ?, description = ?, status = ?, priority = ?,
                            completed_at = CASE WHEN ? = 'completed' THEN CURRENT_TIMESTAMP ELSE completed_at END
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        $input['neighborhood_id'],
                        $input['report_type'],
                        $input['description'] ?? '',
                        $input['status'],
                        $input['priority'] ?? 'medium',
                        $input['status'],
                        $id
                    ]);

                    echo json_encode([
                        'success' => true,
                        'message' => 'تم تحديث البلاغ بنجاح'
                    ]);
                    break;

                case 'infrastructure':
                    $stmt = $pdo->prepare("
                        UPDATE infrastructure
                        SET total_poles = ?, working_poles = ?, total_roads_km = ?, paved_roads_km = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        $input['total_poles'],
                        $input['working_poles'],
                        $input['total_roads_km'],
                        $input['paved_roads_km'],
                        $id
                    ]);

                    echo json_encode([
                        'success' => true,
                        'message' => 'تم تحديث البنية التحتية بنجاح'
                    ]);
                    break;

                default:
                    http_response_code(400);
                    echo json_encode([
                        'success' => false,
                        'message' => 'نوع البيانات غير معروف'
                    ]);
            }
            break;

        case 'DELETE':
            // Delete record
            if (!$id) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'معرف السجل مطلوب'
                ]);
                exit;
            }

            switch ($table) {
                case 'reports':
                    $stmt = $pdo->prepare("DELETE FROM reports WHERE id = ?");
                    $stmt->execute([$id]);
                    echo json_encode([
                        'success' => true,
                        'message' => 'تم حذف البلاغ بنجاح'
                    ]);
                    break;

                case 'parks':
                    $stmt = $pdo->prepare("DELETE FROM parks WHERE id = ?");
                    $stmt->execute([$id]);
                    echo json_encode([
                        'success' => true,
                        'message' => 'تم حذف الحديقة بنجاح'
                    ]);
                    break;

                default:
                    http_response_code(400);
                    echo json_encode([
                        'success' => false,
                        'message' => 'نوع البيانات غير معروف'
                    ]);
            }
            break;

        default:
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'طريقة الطلب غير مسموحة'
            ]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'حدث خطأ في معالجة الطلب',
        'error' => $e->getMessage()
    ]);
}
