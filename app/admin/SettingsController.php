<?php
class SettingsController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index() {
        $settings = $this->getSettings();
        $systemInfo = $this->getSystemInfo();
        
        $data = [
            'page_title' => 'الإعدادات',
            'settings' => $settings,
            'systemInfo' => $systemInfo
        ];
        
        $this->render('settings', $data);
    }

    private function getSettings() {
        try {
            $stmt = $this->db->query("SELECT setting_key, setting_value FROM settings");
            $result = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
            return $result ?: [];
        } catch (Exception $e) {
            return $this->getDefaultSettings();
        }
    }

    private function getDefaultSettings() {
        return [
            'site_name' => 'منتجعات النخلة',
            'site_currency' => 'SAR',
            'max_booking_days' => '30',
            'cancellation_hours' => '24',
            'email_notifications' => '1',
            'sms_notifications' => '0',
            'theme_color' => '#3498db',
            'language' => 'ar',
            'session_timeout' => '60',
            'max_login_attempts' => '5'
        ];
    }

    private function getSystemInfo() {
        return [
            'php_version' => PHP_VERSION,
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'غير معروف',
            'database_version' => $this->getDatabaseVersion(),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'max_execution_time' => ini_get('max_execution_time'),
            'server_name' => $_SERVER['SERVER_NAME'] ?? 'localhost'
        ];
    }

    private function getDatabaseVersion() {
        try {
            $version = $this->db->query("SELECT VERSION() as version")->fetch()['version'];
            return $version ?: 'غير معروف';
        } catch (Exception $e) {
            return 'غير معروف';
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $settings = $_POST['settings'] ?? [];
                
                foreach ($settings as $key => $value) {
                    $stmt = $this->db->prepare("
                        INSERT INTO settings (setting_key, setting_value) 
                        VALUES (?, ?) 
                        ON DUPLICATE KEY UPDATE setting_value = ?
                    ");
                    $stmt->execute([$key, $value, $value]);
                }
                
                echo json_encode([
                    'success' => true, 
                    'message' => 'تم حفظ الإعدادات بنجاح'
                ]);
                
            } catch (Exception $e) {
                echo json_encode([
                    'success' => false, 
                    'message' => 'حدث خطأ أثناء حفظ الإعدادات: ' . $e->getMessage()
                ]);
            }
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