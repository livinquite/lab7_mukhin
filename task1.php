<?php

class Product {
    // Статическое свойство: одно на все объекты
    public static int $total = 0;

    public function __construct() {
        // Увеличиваем счётчик при создании каждого нового объекта
        self::$total++;
    }

    public static function getTotal(): int {
        return self::$total;
    }
}

// Создаём 5 товаров
for ($i = 1; $i <= 5; $i++) {
    new Product();
}

echo "<pre>";
echo "Всего создано товаров: " . Product::getTotal() . "\n";

// Проверяем unset
$tempProduct = new Product();
echo "После создания 6-го товара: " . Product::getTotal() . "\n";

unset($tempProduct);
echo "После unset() 6-го товара: " . Product::getTotal() . "\n";
echo "</pre>";

/* 
 * Объяснение для отчёта:
 * Значение счётчика не изменилось после unset(), потому что в конструкторе 
 * мы только увеличиваем значение (self::$total++). Мы не написали метод 
 * __destruct(), который бы уменьшал счётчик при уничтожении объекта. 
 * Статическое свойство живёт, пока работает скрипт, и не зависит от жизни отдельных объектов.
 */