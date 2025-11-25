<?php
// دوال مساعدة عامة

function getLanguage() {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    
    // إذا كان الرابط فيه /ar/
    if (strpos($uri, '/ar') !== false) {
        return 'ar';
    }
    
    // إذا كان الرابط فيه /en/
    if (strpos($uri, '/en') !== false) {
        return 'en';
    }
    
    // افتراضي عربي
    return 'ar';
}
function asset($path) {
    return '/my-nakhla-resorts/public/assets/' . ltrim($path, '/');
}
function url($path = '') {
    $baseUrl = '/my-nakhla-resorts/public';
    $lang = getLanguage();
    
    if (empty($path)) {
        return $baseUrl . '/' . $lang;
    }
    
    return $baseUrl . '/' . $lang . '/' . ltrim($path, '/');
}
function redirect($url) {
    header("Location: $url");
    exit;
}