<?php

class BaseModel {
    protected static string $table = 'base';

    // Позднее статическое связывание (смотрит, кто вызвал метод)
    public static function getTableLate(): string {
        return static::$table;
    }

    // Раннее статическое связывание (смотрит, где написан метод)
    public static function getTableEarly(): string {
        return self::$table;
    }
}

class User extends BaseModel {
    protected static string $table = 'users';
}

class Order extends BaseModel {
    protected static string $table = 'orders';
}

echo "<pre>";
echo "--- Использование static:: (Позднее связывание) ---\n";
echo "User таблица: " . User::getTableLate() . "\n";    // Вернёт 'users'
echo "Order таблица: " . Order::getTableLate() . "\n";  // Вернёт 'orders'

echo "\n--- Использование self:: (Раннее связывание) ---\n";
echo "User таблица: " . User::getTableEarly() . "\n";   // Вернёт 'base' (ошибка логики!)
echo "Order таблица: " . Order::getTableEarly() . "\n"; // Вернёт 'base' (ошибка логики!)
echo "</pre>";