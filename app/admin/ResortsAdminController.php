<?php
class ResortsAdminController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index() {
        $resorts = $this->getAllResorts();
        $stats = $this->getResortsStats();
        
        $data = [
            'page_title' => 'إدارة المنتجعات',
            'resorts' => $resorts,
            'stats' => $stats
        ];
        
        $this->render('resorts', $data);
    }

    private function getAllResorts() {
        try {
            $stmt = $this->db->query("
                SELECT 
                    r.*,
                    COUNT(u.id) as units_count,
                    COUNT(DISTINCT CASE WHEN u.is_available = TRUE THEN u.id END) as available_units
                FROM resorts r
                LEFT JOIN units u ON r.id = u.resort_id
                GROUP BY r.id
                ORDER BY r.created_at DESC
            ");
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }

    private function getResortsStats() {
        try {
            $totalResorts = $this->db->query("SELECT COUNT(*) as count FROM resorts")->fetch()['count'];
            $activeResorts = $this->db->query("SELECT COUNT(*) as count FROM resorts WHERE is_active = TRUE")->fetch()['count'];
            $totalUnits = $this->db->query("SELECT COUNT(*) as count FROM units")->fetch()['count'];
            $availableUnits = $this->db->query("SELECT COUNT(*) as count FROM units WHERE is_available = TRUE")->fetch()['count'];
            
            return [
                'totalResorts' => $totalResorts ?: 0,
                'activeResorts' => $activeResorts ?: 0,
                'totalUnits' => $totalUnits ?: 0,
                'availableUnits' => $availableUnits ?: 0
            ];
        } catch (Exception $e) {
            return [
                'totalResorts' => 0,
                'activeResorts' => 0,
                'totalUnits' => 0,
                'availableUnits' => 0
            ];
        }
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $stmt = $this->db->prepare("
                    INSERT INTO resorts (name_ar, name_en, description_ar, description_en, location, amenities, is_active, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
                ");
                
                $amenities = isset($_POST['amenities']) ? json_encode($_POST['amenities']) : '[]';
                
                $stmt->execute([
                    $_POST['name_ar'],
                    $_POST['name_en'],
                    $_POST['description_ar'],
                    $_POST['description_en'],
                    $_POST['location'],
                    $amenities,
                    isset($_POST['is_active']) ? 1 : 0
                ]);
                
                echo json_encode(['success' => true, 'message' => 'تم إضافة المنتجع بنجاح']);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء إضافة المنتجع']);
            }
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM resorts WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode(['success' => true, 'message' => 'تم حذف المنتجع بنجاح']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء حذف المنتجع']);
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
            die("Admin view file not found: {$viewFile}");
        }
    }
}