<?php
class ResortsController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index() {
        $language = getLanguage();
        
        $data = [
            'page_title' => $language === 'ar' ? 'منتجعاتنا' : 'Our Resorts',
            'resorts' => $this->getAllResorts(),
            'cities' => $this->getCities()
        ];
        
        $this->render('resorts', $data);
    }
    
    public function show($id) {
        $language = getLanguage();
        $resort = $this->getResortById($id);
        
        if (!$resort) {
            $this->notFound();
            return;
        }
        
        $data = [
            'page_title' => $language === 'ar' ? $resort['name_ar'] : $resort['name_en'],
            'resort' => $resort,
            'units' => $this->getResortUnits($id),
            'whatsapp_number' => $resort['whatsapp_number'] ?? '+966539777881'
        ];
        
        $this->render('resort-details', $data);
    }
    
    private function getAllResorts() {
        $stmt = $this->db->query("SELECT * FROM resorts WHERE is_active = TRUE");
        return $stmt->fetchAll();
    }
    
    private function getResortById($id) {
        $stmt = $this->db->prepare("SELECT * FROM resorts WHERE id = ? AND is_active = TRUE");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    private function getResortUnits($resortId) {
        $stmt = $this->db->prepare("SELECT * FROM units WHERE resort_id = ? AND is_active = TRUE");
        $stmt->execute([$resortId]);
        return $stmt->fetchAll();
    }
    
    private function getCities() {
        $stmt = $this->db->query("SELECT DISTINCT location FROM resorts WHERE is_active = TRUE");
        $locations = $stmt->fetchAll(PDO::FETCH_COLUMN);
        return $locations ?: ['الرياض', 'الأحساء', 'حفر الباطن'];
    }
    
    private function render($view, $data = []) {
        $language = getLanguage();
        extract($data);
        
        $layout = APP_PATH . "/views/{$language}/layouts/main.php";
        $viewFile = APP_PATH . "/views/{$language}/{$view}.php";
        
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
            die("View file not found: {$viewFile}");
        }
    }

    public function getUnitPrice($unitName) {
        $prices = [
            'هوني داي 1' => '800 ر.س',
            'هوني داي 2' => '800 ر.س', 
            'فاملي داي' => '1100 ر.س',
            'برايفت داي' => '1300 ر.س',
            'رويال داي' => '1500 ر.س',
            'كوينز سويت' => '700 ر.س',
            'بريميوم سويت' => '800 ر.س',
            'فيلا ملكية' => '700 ر.س'
        ];
        
        return $prices[$unitName] ?? 'اتصل للاستعلام';
    }
    
    private function notFound() {
        http_response_code(404);
        $language = getLanguage();
        echo $language === 'ar' ? 'المنتجع غير موجود' : 'Resort not found';
        exit;
    }
}