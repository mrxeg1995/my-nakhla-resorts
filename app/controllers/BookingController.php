<?php
class BookingController {
    public function index() {
        $language = getLanguage();
        
        $data = [
            'page_title' => $language === 'ar' ? 'حجز منتجع' : 'Resort Booking',
            'resorts' => $this->getResortsForBooking(),
            'success' => $_GET['success'] ?? false
        ];
        
        $this->render('booking', $data);
    }
    
    public function send() {
        $language = getLanguage();
        
        // معالجة بيانات الحجز
        $bookingData = [
            'resort_id' => $_POST['resort_id'] ?? '',
            'unit_type' => $_POST['unit_type'] ?? '',
            'check_in' => $_POST['check_in'] ?? '',
            'check_out' => $_POST['check_out'] ?? '',
            'guests' => $_POST['guests'] ?? '',
            'name' => $_POST['name'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'email' => $_POST['email'] ?? '',
            'message' => $_POST['message'] ?? ''
        ];
        
        // هنا بتكون عملية الحفظ في قاعدة البيانات
        $bookingId = $this->saveBooking($bookingData);
        
        // إرسال إيميل للإدارة
        $this->sendAdminNotification($bookingData, $bookingId);
        
        // إعادة التوجيه لصفحة النجاح
        $redirectUrl = url("booking?success=1&id={$bookingId}");
        redirect($redirectUrl);
    }
    
    public function whatsapp() {
        $language = getLanguage();
        
        $bookingData = [
            'resort_name' => $_POST['resort_name'] ?? '',
            'unit_type' => $_POST['unit_type'] ?? '',
            'check_in' => $_POST['check_in'] ?? '',
            'check_out' => $_POST['check_out'] ?? '',
            'guests' => $_POST['guests'] ?? '',
            'name' => $_POST['name'] ?? '',
            'phone' => $_POST['phone'] ?? ''
        ];
        
        // إنشاء رسالة الواتساب
        $whatsappMessage = $this->createWhatsAppMessage($bookingData, $language);
        $whatsappNumber = $_POST['whatsapp_number'] ?? '+966539777881';
        
        // توجيه لرابط الواتساب
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($whatsappMessage);
        redirect($whatsappUrl);
    }
    
    private function getResortsForBooking() {
        // بيانات المنتجعات مباشرة بدون الاعتماد على ResortsController
        return [
            [
                'id' => 1,
                'name' => 'منتجع بيوت النخلة للعطلات',
                'name_en' => 'Nakhla Vacation Homes Resort',
                'location' => 'الرياض',
                'image' => 'resort1.jpg',
                'description' => 'منتجع فاخر يوفر وحدات عائلية مميزة مع مسابح خاصة',
                'whatsapp' => '+966539777881'
            ],
            [
                'id' => 2, 
                'name' => 'منتجع أورورا',
                'name_en' => 'Aurora Resort',
                'location' => 'الرياض',
                'image' => 'resort2.jpg',
                'description' => 'تجربة فريدة مع تصاميم حديثة ومرافق متكاملة',
                'whatsapp' => '+966539777881'
            ],
            [
                'id' => 3,
                'name' => 'منتجع النخلة الترفيهي',
                'name_en' => 'Nakhla Entertainment Resort', 
                'location' => 'الأحساء',
                'image' => 'resort3.jpg',
                'description' => 'عرض خاص! ألعاب وجلسات خارجية مجانية',
                'whatsapp' => '+966539777881'
            ],
            [
                'id' => 4,
                'name' => 'منتجع النخلة الريفي',
                'name_en' => 'Nakhla Rural Resort',
                'location' => 'حفر الباطن', 
                'image' => 'resort4.jpg',
                'description' => 'تجربة ريفية هادئة في أحضان الطبيعة',
                'whatsapp' => '+966539777881'
            ]
        ];
    }
    
    private function saveBooking($data) {
        // مؤقتاً - رقم وهمي
        return rand(1000, 9999);
        
        // لاحقاً: حفظ في قاعدة البيانات
        // $db = Database::getInstance();
        // $sql = "INSERT INTO bookings ...";
        // return $db->lastInsertId();
    }
    
    private function sendAdminNotification($data, $bookingId) {
        // مؤقتاً - مجرد مثال
        error_log("New Booking #{$bookingId}: " . json_encode($data));
        
        // لاحقاً: إرسال إيميل حقيقي
        /*
        $to = "admin@nakhla-resorts.com";
        $subject = "حجز جديد - منتجعات النخلة";
        $message = "تفاصيل الحجز...";
        mail($to, $subject, $message);
        */
    }
    
    private function createWhatsAppMessage($data, $language) {
        if ($language === 'ar') {
            return "مرحباً، أريد حجز منتجع:\n\n" .
                   "المنتجع: {$data['resort_name']}\n" .
                   "نوع الوحدة: {$data['unit_type']}\n" . 
                   "تاريخ الوصول: {$data['check_in']}\n" .
                   "تاريخ المغادرة: {$data['check_out']}\n" .
                   "عدد الضيوف: {$data['guests']}\n" .
                   "الاسم: {$data['name']}\n" .
                   "الهاتف: {$data['phone']}\n\n" .
                   "شكراً - منتجعات النخلة";
        } else {
            return "Hello, I want to book a resort:\n\n" .
                   "Resort: {$data['resort_name']}\n" .
                   "Unit Type: {$data['unit_type']}\n" .
                   "Check-in: {$data['check_in']}\n" .
                   "Check-out: {$data['check_out']}\n" .
                   "Guests: {$data['guests']}\n" .
                   "Name: {$data['name']}\n" .
                   "Phone: {$data['phone']}\n\n" .
                   "Thanks - Nakhla Resorts";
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