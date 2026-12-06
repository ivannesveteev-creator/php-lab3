<?php
require 'vendor/autoload.php';

use App\MagicClass;
use App\Point;
use App\Vector;

echo "<h3>1. Демонстрация магических методов MagicClass</h3>";

$obj = new MagicClass();           // __construct
$obj->unknownMethod();             // __call
MagicClass::unknownStatic();       // __callStatic
$val = $obj->hiddenProp;           // __get
$obj->hiddenProp = 123;            // __set
isset($obj->hiddenProp);           // __isset
unset($obj->hiddenProp);           // __unset
$ser = serialize($obj);            // __sleep
$unser = unserialize($ser);        // __wakeup
echo $obj;                         // __toString
$obj();                            // __invoke
$exported = var_export($obj, true);
eval('$restored = ' . $exported . ';'); // __set_state
$clone = clone $obj;               // __clone
var_dump($obj);                    // __debugInfo
echo "<br>";

echo "<h3>2. Геометрия (Point и Vector)</h3>";

$t1 = new Point(2, 3);
$v1 = new Vector(3, 4);    // длина 5
$v2 = new Vector(0, 0);    // нулевой вектор
$v3 = new Vector(-4, 3);   // перпендикулярен V1 (3*(-4) + 4*3 = 0)

echo "Точка T1: $t1<br>";
echo "Вектор V1: $v1, длина = " . $v1->getLength() . "<br>";
echo "Вектор V2: $v2, длина = " . $v2->getLength() . ", нулевой: " . ($v2->isZero() ? "Да" : "Нет") . "<br>";
echo "Вектор V3: $v3, длина = " . $v3->getLength() . "<br>";

echo "V1 и V3 перпендикулярны? " . ($v1->isPerpendicular($v3) ? "Да" : "Нет") . "<br>";

// Переносим точку T1 на вектор V1
$t1->moveX($v1->x);
$t1->moveY($v1->y);
echo "Точка T1 после переноса на вектор V1: $t1<br><br>";

echo "<b>Завершение скрипта (вызов __destruct):</b><br>";