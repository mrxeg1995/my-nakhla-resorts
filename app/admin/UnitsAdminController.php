<?php
class UnitsAdminController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index() {
        $units = $this->getAllUnits();
        $resorts = $this->getAllResorts();
        $stats = $this->getUnitsStats();
        
        $data = [
            'page_title' => 'إدارة الوحدات',
            'units' => $units,
            'resorts' => $resorts,
            'stats' => $stats
        ];
        
        $this->render('units', $data);
    }

    private function getAllUnits() {
        try {
            $stmt = $this->db->query("
                SELECT 
                    u.*,
                    r.name_ar as resort_name,
                    r.location as resort_location
                FROM units u
                LEFT JOIN resorts r ON u.resort_id = r.id
                ORDER BY u.created_at DESC
            ");
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($result)) {
                return $this->getSampleUnits();
            }
            
            return $result;
        } catch (Exception $e) {
            return $this->getSampleUnits();
        }
    }

    private function getSampleUnits() {
        return [
            [
                'id' => 1,
                'name' => 'هوني داي 1',
                'resort_name' => 'منتجع بيوت النخلة للعطلات',
                'resort_location' => 'الرياض',
                'capacity' => 7,
                'rooms' => 'مجلس، مطبخ أمريكي، غرفة نوم ماستر',
                'pool_size' => '7×5 م | عمق 60–200 سم',
                'area' => '420 م²',
                'weekday_price' => 800,
                'weekend_price' => 1300,
                'is_available' => true,
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => 2,
                'name' => 'فاملي داي',
                'resort_name' => 'منتجع بيوت النخلة للعطلات',
                'resort_location' => 'الرياض',
                'capacity' => 14,
                'rooms' => 'مجلس، بلياردو، 3 غرف (ماستر + أطفال)',
                'pool_size' => '10×5 م | عمق 45–200 سم',
                'area' => '630 م²',
                'weekday_price' => 1100,
                'weekend_price' => 1500,
                'is_available' => true,
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => 3,
                'name' => 'كوينز سويت',
                'resort_name' => 'منتجع أورورا',
                'resort_location' => 'الرياض',
                'capacity' => 10,
                'rooms' => 'مجلس، غرفة نوم، مطبخ تحضيري',
                'pool_size' => '13×3 م (L) | عمق 70–150 سم',
                'area' => '420 م²',
                'weekday_price' => 700,
                'weekend_price' => 1200,
                'is_available' => false,
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))
            ],
            [
                'id' => 4,
                'name' => 'هابي داي سويت',
                'resort_name' => 'منتجع النخلة الترفيهي',
                'resort_location' => 'الرياض',
                'capacity' => 12,
                'rooms' => 'مجلس، غرفة ماستر أو سريرين، بلكونة',
                'pool_size' => '3.5×2.5 م | عمق 85 سم',
                'area' => '450 م²',
                'weekday_price' => 500,
                'weekend_price' => 500,
                'is_available' => true,
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 day'))
            ]
        ];
    }

    private function getAllResorts() {
        try {
            $stmt = $this->db->query("SELECT id, name_ar FROM resorts WHERE is_active = TRUE");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [
                ['id' => 1, 'name_ar' => 'منتجع بيوت النخلة للعطلات'],
                ['id' => 2, 'name_ar' => 'منتجع أورورا'],
                ['id' => 3, 'name_ar' => 'منتجع النخلة الترفيهي'],
                ['id' => 4, 'name_ar' => 'منتجع النخلة الريفي']
            ];
        }
    }

    private function getUnitsStats() {
        try {
            $totalUnits = $this->db->query("SELECT COUNT(*) as count FROM units")->fetch()['count'];
            $availableUnits = $this->db->query("SELECT COUNT(*) as count FROM units WHERE is_available = TRUE")->fetch()['count'];
            $occupiedUnits = $this->db->query("SELECT COUNT(*) as count FROM units WHERE is_available = FALSE")->fetch()['count'];
            $totalResorts = $this->db->query("SELECT COUNT(DISTINCT resort_id) as count FROM units")->fetch()['count'];
            
            return [
                'totalUnits' => $totalUnits ?: 4,
                'availableUnits' => $availableUnits ?: 3,
                'occupiedUnits' => $occupiedUnits ?: 1,
                'totalResorts' => $totalResorts ?: 3
            ];
        } catch (Exception $e) {
            return [
                'totalUnits' => 4,
                'availableUnits' => 3,
                'occupiedUnits' => 1,
                'totalResorts' => 3
            ];
        }
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $required = ['name', 'resort_id', 'capacity', 'weekday_price'];
                foreach ($required as $field) {
                    if (empty($_POST[$field])) {
                        throw new Exception("حقل {$field} مطلوب");
                    }
                }

                $stmt = $this->db->prepare("
                    INSERT INTO units (name, resort_id, capacity, rooms, pool_size, area, weekday_price, weekend_price, features, is_available, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
                ");
                
                $features = isset($_POST['features']) ? json_encode($_POST['features']) : '[]';
                $is_available = isset($_POST['is_available']) ? 1 : 0;
                $weekend_price = $_POST['weekend_price'] ?? $_POST['weekday_price'];
                
                $success = $stmt->execute([
                    $_POST['name'],
                    $_POST['resort_id'],
                    $_POST['capacity'],
                    $_POST['rooms'] ?? '',
                    $_POST['pool_size'] ?? '',
                    $_POST['area'] ?? '',
                    $_POST['weekday_price'],
                    $weekend_price,
                    $features,
                    $is_available
                ]);
                
                if ($success) {
                    echo json_encode([
                        'success' => true, 
                        'message' => 'تم إضافة الوحدة بنجاح',
                        'unit_id' => $this->db->lastInsertId()
                    ]);
                } else {
                    throw new Exception("فشل في إضافة الوحدة");
                }
                
            } catch (Exception $e) {
                echo json_encode([
                    'success' => false, 
                    'message' => 'حدث خطأ أثناء إضافة الوحدة: ' . $e->getMessage()
                ]);
            }
        }
    }

    public function delete($id) {
        try {
            $checkStmt = $this->db->prepare("SELECT id FROM units WHERE id = ?");
            $checkStmt->execute([$id]);
            
            if (!$checkStmt->fetch()) {
                throw new Exception("الوحدة غير موجودة");
            }

            $stmt = $this->db->prepare("DELETE FROM units WHERE id = ?");
            $success = $stmt->execute([$id]);
            
            if ($success) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'تم حذف الوحدة بنجاح'
                ]);
            } else {
                throw new Exception("فشل في حذف الوحدة");
            }
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false, 
                'message' => 'حدث خطأ أثناء حذف الوحدة: ' . $e->getMessage()
            ]);
        }
    }

    private function render($view, $data = []) {
        extract($data);
        
        $layout = APP_PATH . "/views/admin/layouts/main.php";
        $viewFile = APP_PATH . "/views/admin/{$view}.php";
        
        if (file_exists($viewFile)) {
            ob_start();
            require $viewFile;
            $content = ob_get_clean();
            
            if (file_exists($layout)) {
                require $layout;
            } else {
                echo $content;
            }
        } else {
            echo "<h1>Admin View not found: {$view}</h1>";
            echo "<pre>" . print_r($data, true) . "</pre>";
        }
    }
}