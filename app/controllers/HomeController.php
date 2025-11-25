<?php
class HomeController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index() {
        $language = getLanguage();
        
        $data = [
            'page_title' => $language === 'ar' ? 'الصفحة الرئيسية' : 'Home Page',
            'featured_resorts' => $this->getFeaturedResorts()
        ];
        
        $this->render('home', $data);
    }
    
    private function getFeaturedResorts() {
        $stmt = $this->db->query("SELECT * FROM resorts WHERE is_active = TRUE LIMIT 3");
        return $stmt->fetchAll();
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
            require $layout;
        } else {
            die("View file not found: {$viewFile}");
        }
    }
}