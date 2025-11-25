<?php
class DashboardController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index() {
        $stats = $this->getDashboardStats();
        $recentBookings = $this->getRecentBookings();
        
        $data = [
            'page_title' => 'لوحة التحكم',
            'stats' => $stats,
            'recentBookings' => $recentBookings
        ];
        
        $this->render('dashboard', $data);
    }

    private function getDashboardStats() {
        try {
            // إحصائيات الحجوزات
            $totalBookings = $this->db->query("SELECT COUNT(*) as count FROM bookings")->fetch()['count'];
            $pendingBookings = $this->db->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'")->fetch()['count'];
            $confirmedBookings = $this->db->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'confirmed'")->fetch()['count'];
            
            // إحصائيات المنتجعات والوحدات
            $resortsCount = $this->db->query("SELECT COUNT(*) as count FROM resorts WHERE is_active = TRUE")->fetch()['count'];
            $unitsCount = $this->db->query("SELECT COUNT(*) as count FROM units WHERE is_active = TRUE")->fetch()['count'];
            
            // الإيرادات
            $revenueResult = $this->db->query("SELECT SUM(total_price) as total FROM bookings WHERE status = 'confirmed'")->fetch();
            $revenue = $revenueResult['total'] ?? 0;
            
            return [
                'totalBookings' => $totalBookings ?: 0,
                'pendingBookings' => $pendingBookings ?: 0,
                'confirmedBookings' => $confirmedBookings ?: 0,
                'resortsCount' => $resortsCount ?: 0,
                'unitsCount' => $unitsCount ?: 0,
                'revenue' => number_format($revenue ?: 0, 2)
            ];
        } catch (Exception $e) {
            return [
                'totalBookings' => 0,
                'pendingBookings' => 0,
                'confirmedBookings' => 0,
                'resortsCount' => 0,
                'unitsCount' => 0,
                'revenue' => '0.00'
            ];
        }
    }

    private function getRecentBookings() {
        try {
            $stmt = $this->db->query("
                SELECT b.*, r.name_ar as resort_name, c.customer_name 
                FROM bookings b 
                LEFT JOIN resorts r ON b.resort_id = r.id 
                ORDER BY b.created_at DESC 
                LIMIT 5
            ");
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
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