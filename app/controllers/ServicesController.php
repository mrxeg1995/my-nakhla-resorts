<?php
class ServicesController {
    public function index() {
        $language = getLanguage();
        
        $data = [
            'page_title' => $language === 'ar' ? 'خدماتنا' : 'Our Services',
            'services' => $this->getServices($language)
        ];
        
        $this->render('services', $data);
    }
    
    private function getServices($language) {
        if ($language === 'ar') {
            return [
                ['icon' => '🏊', 'title' => 'مسابح خاصة', 'description' => 'مسابح فاخرة بمقاسات مختلفة تناسب جميع الأذواق'],
                ['icon' => '🏠', 'title' => 'وحدات سكنية فاخرة', 'description' => 'تصاميم راقية وتجهيزات متكاملة لراحتكم'],
                ['icon' => '🎯', 'title' => 'أنشطة ترفيهية', 'description' => 'بلياردو، ألعاب، وجلسات خارجية مميزة'],
                ['icon' => '🎉', 'title' => 'حفلات ومناسبات', 'description' => 'تنظيم الحفلات والعزائم في أجواء مميزة']
            ];
        } else {
            return [
                ['icon' => '🏊', 'title' => 'Private Pools', 'description' => 'Luxury pools in different sizes to suit all tastes'],
                ['icon' => '🏠', 'title' => 'Luxury Units', 'description' => 'Elegant designs and integrated facilities for your comfort'],
                ['icon' => '🎯', 'title' => 'Entertainment Activities', 'description' => 'Billards, games, and distinctive outdoor sessions'],
                ['icon' => '🎉', 'title' => 'Parties & Events', 'description' => 'Organizing parties and gatherings in distinctive atmospheres']
            ];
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