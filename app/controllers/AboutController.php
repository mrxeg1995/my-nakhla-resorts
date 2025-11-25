<?php
class AboutController {
    public function index() {
        $language = getLanguage();
        
        $data = [
            'page_title' => $language === 'ar' ? 'من نحن' : 'About Us',
            'about_text' => $this->getAboutText($language)
        ];
        
        $this->render('about', $data);
    }
    
    private function getAboutText($language) {
        if ($language === 'ar') {
            return "
                <h2>مرحباً بكم في منتجعات النخلة</h2>
                <p>نحن رواد في تقديم تجارب الإقامة الفاخرة والاستجمام في أجمل الوجهات across المملكة.</p>
                <p>نسعى دائماً لتقديم أفضل الخدمات وأرقى الوحدات السكنية التي تلبي تطلعات عملائنا الكرام.</p>
            ";
        } else {
            return "
                <h2>Welcome to Nakhla Resorts</h2>
                <p>We are leaders in providing luxury accommodation and recreation experiences in the finest destinations across the Kingdom.</p>
                <p>We always strive to provide the best services and finest residential units that meet the aspirations of our valued customers.</p>
            ";
        }
    }
    
    private function render($view, $data = []) {
        $language = getLanguage();
        extract($data);
        
        $layout = __DIR__ . "/../views/{$language}/layouts/main.php";
        $viewFile = __DIR__ . "/../views/{$language}/{$view}.php";
        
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