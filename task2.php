<?php

class MathHelper {
    public static float $pi = 3.14159;

    public static function add(float $a, float $b): float {
        return $a + $b;
    }

    public static function subtract(float $a, float $b): float {
        return $a - $b;
    }

    public static function multiply(float $a, float $b): float {
        return $a * $b;
    }

    public static function divide(float $a, float $b): float {
        if ($b === 0.0) {
            throw new Exception("Ошибка: деление на ноль!");
        }
        return $a / $b;
    }

    public static function circleArea(float $r): float {
        return self::$pi * ($r ** 2);
    }
}

echo "<pre>";
echo "Сложение (10 + 5): " . MathHelper::add(10, 5) . "\n";
echo "Вычитание (10 - 5): " . MathHelper::subtract(10, 5) . "\n";
echo "Умножение (10 * 5): " . MathHelper::multiply(10, 5) . "\n";

// Проверка деления с обработкой ошибки
try {
    echo "Деление (10 / 2): " . MathHelper::divide(10, 2) . "\n";
    echo "Деление (10 / 0): " . MathHelper::divide(10, 0) . "\n"; // Сюда код не дойдёт, сработает catch
} catch (Exception $e) {
    echo "Деление (10 / 0): " . $e->getMessage() . "\n";
}

echo "Площадь круга (r=2): " . MathHelper::circleArea(2) . "\n";
echo "</pre>";