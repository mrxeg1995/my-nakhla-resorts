<?php
class Language {
    private static $strings = [];

    public static function load($lang) {
        $file = __DIR__ . "/../lang/{$lang}.php";
        if (file_exists($file)) {
            self::$strings = require $file;
        } else {
            // استخدام اللغة الافتراضية
            self::$strings = require __DIR__ . "/../lang/ar.php";
        }
    }

    public static function get($key, $default = '') {
        return self::$strings[$key] ?? $default;
    }

    public static function getAll() {
        return self::$strings;
    }
}

// تحميل اللغة تلقائياً
Language::load(getLanguage());