<?php
class Router
{
    private $routes = [];

    public function __construct()
    {
        $this->loadRoutes();
    }

   private function loadRoutes()
{
    $this->routes = [
        'GET' => [
            '' => 'HomeController@index',
            'home' => 'HomeController@index',
            'resorts' => 'ResortsController@index',
            'resorts/([0-9]+)' => 'ResortsController@show',
            'about' => 'AboutController@index',
            'services' => 'ServicesController@index',
            'privacy' => 'PrivacyController@index',
            'booking' => 'BookingController@index',

            // Routes للغات
            'ar' => 'HomeController@index',
            'en' => 'HomeController@index',
            'ar/home' => 'HomeController@index',
            'en/home' => 'HomeController@index',
            'ar/resorts' => 'ResortsController@index',
            'en/resorts' => 'ResortsController@index',
            'ar/resorts/([0-9]+)' => 'ResortsController@show',
            'en/resorts/([0-9]+)' => 'ResortsController@show',

            // Routes الناقصة
            'ar/about' => 'AboutController@index',
            'en/about' => 'AboutController@index',
            'ar/services' => 'ServicesController@index',
            'en/services' => 'ServicesController@index',
            'ar/privacy' => 'PrivacyController@index',
            'en/privacy' => 'PrivacyController@index',
            'ar/booking' => 'BookingController@index',
            'en/booking' => 'BookingController@index',

            // Admin Routes - بدون مصادقة مؤقتاً
            'admin' => 'admin/DashboardController@index',
            'admin/' => 'admin/DashboardController@index',
            'admin/dashboard' => 'admin/DashboardController@index',
            'admin/dashboard/' => 'admin/DashboardController@index',
            'admin/resorts' => 'admin/ResortsAdminController@index',
            'admin/resorts/' => 'admin/ResortsAdminController@index',
            'admin/units' => 'admin/UnitsAdminController@index',
            'admin/units/' => 'admin/UnitsAdminController@index',
            'admin/bookings' => 'admin/BookingsAdminController@index',
            'admin/bookings/' => 'admin/BookingsAdminController@index',
            'admin/settings' => 'admin/SettingsController@index',
            'admin/settings/' => 'admin/SettingsController@index',

            // Routes جديدة للتفاصيل والتعديل
            'admin/resorts/([0-9]+)' => 'admin/ResortsAdminController@show',
            'admin/resorts/edit/([0-9]+)' => 'admin/ResortsAdminController@edit',
            'admin/units/([0-9]+)' => 'admin/UnitsAdminController@show',
            'admin/units/edit/([0-9]+)' => 'admin/UnitsAdminController@edit',
            'admin/bookings/([0-9]+)' => 'admin/BookingsAdminController@show'
        ],
        'POST' => [
            'booking/send' => 'BookingController@send',
            'booking/whatsapp' => 'BookingController@whatsapp',
            'ar/booking/send' => 'BookingController@send',
            'en/booking/send' => 'BookingController@send',
            'ar/booking/whatsapp' => 'BookingController@whatsapp',
            'en/booking/whatsapp' => 'BookingController@whatsapp',

            // Admin POST Routes - بدون مصادقة مؤقتاً
            'admin/resorts/create' => 'admin/ResortsAdminController@create',
            'admin/resorts/update' => 'admin/ResortsAdminController@update',
            'admin/resorts/delete/([0-9]+)' => 'admin/ResortsAdminController@delete',
            
            'admin/units/create' => 'admin/UnitsAdminController@create',
            'admin/units/update' => 'admin/UnitsAdminController@update',
            'admin/units/delete/([0-9]+)' => 'admin/UnitsAdminController@delete',
            
            'admin/bookings/update-status' => 'admin/BookingsAdminController@updateStatus',
            'admin/bookings/delete/([0-9]+)' => 'admin/BookingsAdminController@delete',
            
            'admin/settings/update' => 'admin/SettingsController@update'
        ],
        'DELETE' => [
            // DELETE Routes للـ API
            'admin/resorts/delete/([0-9]+)' => 'admin/ResortsAdminController@delete',
            'admin/units/delete/([0-9]+)' => 'admin/UnitsAdminController@delete',
            'admin/bookings/delete/([0-9]+)' => 'admin/BookingsAdminController@delete'
        ]
    ];
}

    public function run()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $this->getUri();

        $found = false;

        foreach ($this->routes[$method] as $route => $action) {
            $pattern = "#^{$route}$#";

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $this->callAction($action, $matches);
                $found = true;
                break;
            }
        }

        if (!$found) {
            $this->notFound();
        }
    }

    private function getUri()
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $uri = str_replace('/my-nakhla-resorts/public/', '', $uri);
        $uri = trim($uri, '/');
        return $uri;
    }

    private function callAction($action, $params = [])
    {
        list($controller, $method) = explode('@', $action);

        // تحديد إذا كان كونترولر عادي أو admin
        if (strpos($controller, 'admin/') === 0) {
            // كونترولر admin
            $controller = str_replace('admin/', '', $controller);
            $controllerFile = APP_PATH . "/admin/{$controller}.php";
        } else {
            // كونترولر عادي
            $controllerFile = APP_PATH . "/controllers/{$controller}.php";
        }

        if (file_exists($controllerFile)) {
            require_once $controllerFile;

            if (class_exists($controller)) {
                $controllerInstance = new $controller();

                if (method_exists($controllerInstance, $method)) {
                    call_user_func_array([$controllerInstance, $method], $params);
                } else {
                    $this->notFound();
                }
            } else {
                $this->notFound();
            }
        } else {
            echo "Controller file not found: {$controllerFile}";
            $this->notFound();
        }
    }

    private function notFound()
    {
        http_response_code(404);
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <title>404 - الصفحة غير موجودة</title>
            <style>
                body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
                h1 { color: #d32f2f; }
                a { color: #4caf50; text-decoration: none; }
            </style>
        </head>
        <body>
            <h1>404 - الصفحة غير موجودة</h1>
            <p>الصفحة التي تبحث عنها غير موجودة.</p>
            <p><a href='/my-nakhla-resorts/public/'>العودة للصفحة الرئيسية</a></p>
        </body>
        </html>";
        exit;
    }
}