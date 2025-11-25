<?php
class BookingsAdminController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index() {
        $bookings = $this->getAllBookings();
        $stats = $this->getBookingStats();
        
        $data = [
            'page_title' => 'إدارة الحجوزات',
            'bookings' => $bookings,
            'stats' => $stats
        ];
        
        $this->render('bookings', $data);
    }

    private function getAllBookings() {
        try {
            $stmt = $this->db->query("
                SELECT 
                    b.*,
                    r.name_ar as resort_name,
                    u.name as unit_name,
                    c.customer_name,
                    c.phone as customer_phone
                FROM bookings b
                LEFT JOIN resorts r ON b.resort_id = r.id
                LEFT JOIN units u ON b.unit_id = u.id
                LEFT JOIN customers c ON b.customer_id = c.id
                ORDER BY b.created_at DESC
            ");
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }

    private function getBookingStats() {
        try {
            $total = $this->db->query("SELECT COUNT(*) as count FROM bookings")->fetch()['count'];
            $pending = $this->db->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'")->fetch()['count'];
            $confirmed = $this->db->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'confirmed'")->fetch()['count'];
            $cancelled = $this->db->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'cancelled'")->fetch()['count'];
            
            return [
                'total' => $total ?: 0,
                'pending' => $pending ?: 0,
                'confirmed' => $confirmed ?: 0,
                'cancelled' => $cancelled ?: 0
            ];
        } catch (Exception $e) {
            return [
                'total' => 0,
                'pending' => 0,
                'confirmed' => 0,
                'cancelled' => 0
            ];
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