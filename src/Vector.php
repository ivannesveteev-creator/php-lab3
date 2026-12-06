<?php
namespace App;

class Vector
{
    public $x;
    public $y;

    public function __construct($x, $y)
    {
        $this->x = $x;
        $this->y = $y;
    }

    // Длина вектора по теореме Пифагора
    public function getLength()
    {
        return sqrt($this->x * $this->x + $this->y * $this->y);
    }

    // Проверка на нулевой вектор
    public function isZero()
    {
        return ($this->x == 0 && $this->y == 0);
    }

    // Проверка перпендикулярности через скалярное произведение (должно быть 0)
    public function isPerpendicular(Vector $other)
    {
        // Если один из векторов нулевой, считаем, что перпендикулярности нет
        if ($this->isZero() || $other->isZero()) {
            return false;
        }
        $scalar = $this->x * $other->x + $this->y * $other->y;
        return ($scalar == 0);
    }

    public function __toString()
    {
        return "(" . $this->x . "; " . $this->y . ")";
    }
}