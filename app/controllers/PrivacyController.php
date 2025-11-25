<?php
class PrivacyController {
    public function index() {
        $language = getLanguage();
        
        $data = [
            'page_title' => $language === 'ar' ? 'سياسة الخصوصية' : 'Privacy Policy',
            'privacy_content' => $this->getPrivacyContent($language)
        ];
        
        $this->render('privacy', $data);
    }
    
    private function getPrivacyContent($language) {
        if ($language === 'ar') {
            return "
                <h2>سياسة الخصوصية</h2>
                <p>نحن في منتجعات النخلة نحترم خصوصيتك ونلتزم بحماية بياناتك الشخصية.</p>
                
                <h3>البيانات التي نجمعها</h3>
                <p>نجمع البيانات الضرورية لإتمام عملية الحجز وتقديم أفضل خدمة لكم.</p>
                
                <h3>استخدام البيانات</h3>
                <p>نستخدم بياناتك فقط للأغراض المعلنة ولا نشاركها مع أطراف ثالثة.</p>
            ";
        } else {
            return "
                <h2>Privacy Policy</h2>
                <p>At Nakhla Resorts, we respect your privacy and are committed to protecting your personal data.</p>
                
                <h3>Data We Collect</h3>
                <p>We collect necessary data to complete the booking process and provide you with the best service.</p>
                
                <h3>Data Usage</h3>
                <p>We use your data only for the stated purposes and do not share it with third parties.</p>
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