<?php

class Config {
    private static array $settings = [];

    public static function set(string $key, mixed $value): void {
        self::$settings[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed {
        // Если ключа нет, вернём $default (используем оператор ??)
        return self::$settings[$key] ?? $default;
    }

    public static function all(): array {
        return self::$settings;
    }

    // Бонус (*)
    public static function remove(string $key): void {
        unset(self::$settings[$key]);
    }
}

echo "<pre>";
// Задаём настройки
Config::set('app_name', 'MySuperApp');
Config::set('debug_mode', true);
Config::set('version', '2.0');

// Получаем существующую
echo "Имя приложения: " . Config::get('app_name') . "\n";

// Получаем несуществующую с дефолтным значением
echo "Тема оформления: " . Config::get('theme', 'light') . "\n";

// Удаляем настройку (*)
Config::remove('debug_mode');

// Выводим всё, что осталось
echo "\nВсе текущие настройки:\n";
print_r(Config::all());
echo "</pre>";