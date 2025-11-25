<?php
class SeedData {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function run() {
        $this->insertResorts();
        $this->insertUnits();
        echo "✅ تم إدخال البيانات التجريبية بنجاح!";
    }

    private function insertResorts() {
        $resorts = [
            [
                'name_ar' => 'منتجع بيوت النخلة للعطلات',
                'name_en' => 'Nakhla Vacation Homes Resort',
                'location' => 'الرياض',
                'description_ar' => 'منتجع فاخر يوفر وحدات عائلية مميزة مع مسابح خاصة',
                'description_en' => 'Luxury resort offering distinctive family units with private pools',
                'whatsapp_number' => '+966539777881'
            ],
            [
                'name_ar' => 'منتجع أورورا',
                'name_en' => 'Aurora Resort', 
                'location' => 'الرياض',
                'description_ar' => 'تجربة فريدة مع تصاميم حديثة ومرافق متكاملة',
                'description_en' => 'Unique experience with modern designs and integrated facilities',
                'whatsapp_number' => '+966539777881'
            ],
            [
                'name_ar' => 'منتجع النخلة الترفيهي',
                'name_en' => 'Nakhla Entertainment Resort',
                'location' => 'الأحساء', 
                'description_ar' => 'عرض خاص! ألعاب وجلسات خارجية مجانية',
                'description_en' => 'Special offer! Free games and outdoor sessions',
                'whatsapp_number' => '+966539777881'
            ],
            [
                'name_ar' => 'منتجع النخلة الريفي', 
                'name_en' => 'Nakhla Rural Resort',
                'location' => 'حفر الباطن',
                'description_ar' => 'تجربة ريفية هادئة في أحضان الطبيعة',
                'description_en' => 'Quiet rural experience in the heart of nature',
                'whatsapp_number' => '+966539777881'
            ]
        ];

        foreach ($resorts as $resort) {
            $check = $this->db->prepare("SELECT id FROM resorts WHERE name_ar = ?");
            $check->execute([$resort['name_ar']]);
            
            if ($check->rowCount() == 0) {
                $stmt = $this->db->prepare("INSERT INTO resorts (name_ar, name_en, location, description_ar, description_en, whatsapp_number) 
                                          VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $resort['name_ar'], $resort['name_en'], $resort['location'],
                    $resort['description_ar'], $resort['description_en'], $resort['whatsapp_number']
                ]);
            }
        }
    }

    private function insertUnits() {
        // أولاً نجيب الـ IDs الخاصة بالمنتجعات
        $resorts = $this->db->query("SELECT id, name_ar FROM resorts")->fetchAll();
        $resortIds = [];
        
        foreach ($resorts as $resort) {
            $resortIds[$resort['name_ar']] = $resort['id'];
        }

        $units = [
            // منتجع بيوت النخلة
            [
                'resort_id' => $resortIds['منتجع بيوت النخلة للعطلات'],
                'name_ar' => 'هوني داي 1', 'name_en' => 'Honey Day 1',
                'capacity' => '7 أشخاص', 'weekday_price' => 800, 'weekend_price' => 1300,
                'rooms_description_ar' => 'مجلس (7 أشخاص)، مطبخ أمريكي، غرفة نوم ماستر',
                'rooms_description_en' => 'Living room (7 people), American kitchen, master bedroom',
                'pool_size' => '7×5 م', 'pool_depth' => 'عمق 60–200 سم', 'area' => '420 م²'
            ],
            [
                'resort_id' => $resortIds['منتجع بيوت النخلة للعطلات'],
                'name_ar' => 'هوني داي 2', 'name_en' => 'Honey Day 2', 
                'capacity' => '7 أشخاص', 'weekday_price' => 800, 'weekend_price' => 1300,
                'rooms_description_ar' => 'نفس التفاصيل أعلاه',
                'rooms_description_en' => 'Same details as above',
                'pool_size' => '7×5 م', 'pool_depth' => 'عمق 60–200 سم', 'area' => '420 م²'
            ],
            // ... باقي الوحدات بنفس الطريقة
        ];

        foreach ($units as $unit) {
            $check = $this->db->prepare("SELECT id FROM units WHERE name_ar = ? AND resort_id = ?");
            $check->execute([$unit['name_ar'], $unit['resort_id']]);
            
            if ($check->rowCount() == 0) {
                $stmt = $this->db->prepare("INSERT INTO units (resort_id, name_ar, name_en, capacity, rooms_description_ar, rooms_description_en, pool_size, pool_depth, area, weekday_price, weekend_price) 
                                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $unit['resort_id'], $unit['name_ar'], $unit['name_en'], $unit['capacity'],
                    $unit['rooms_description_ar'], $unit['rooms_description_en'], $unit['pool_size'],
                    $unit['pool_depth'], $unit['area'], $unit['weekday_price'], $unit['weekend_price']
                ]);
            }
        }
    }
}

// تشغيل إدخال البيانات إذا تم طلب الملف مباشرة
if (basename(__FILE__) == basename($_SERVER['PHP_SELF'])) {
    require_once 'db.php';
    $seed = new SeedData();
    $seed->run();
}