<?php
namespace App;

class MagicClass
{
    public $data = "тест";

    public function __construct()
    {
        echo "__construct вызван (создание объекта)<br>";
    }

    public function __destruct()
    {
        echo "__destruct вызван (уничтожение объекта)<br>";
    }

    public function __call($name, $arguments)
    {
        echo "__call вызван (вызов недоступного метода $name)<br>";
    }

    public static function __callStatic($name, $arguments)
    {
        echo "__callStatic вызван (вызов недоступного статического метода $name)<br>";
    }

    public function __get($name)
    {
        echo "__get вызван (чтение недоступного свойства $name)<br>";
    }

    public function __set($name, $value)
    {
        echo "__set вызван (запись в недоступное свойство $name)<br>";
    }

    public function __isset($name)
    {
        echo "__isset вызван (проверка isset/empty для $name)<br>";
        return false;
    }

    public function __unset($name)
    {
        echo "__unset вызван (удаление свойства $name через unset)<br>";
    }

    public function __sleep()
    {
        echo "__sleep вызван (перед serialize)<br>";
        return array('data');
    }

    public function __wakeup()
    {
        echo "__wakeup вызван (при unserialize)<br>";
    }

    public function __toString()
    {
        return "__toString вызван (приведение объекта к строке)<br>";
    }

    public function __invoke()
    {
        echo "__invoke вызван (вызов объекта как функции)<br>";
    }

    public static function __set_state($an_array)
    {
        echo "__set_state вызван (при var_export)<br>";
        return new self();
    }

    public function __clone()
    {
        echo "__clone вызван (клонирование объекта)<br>";
    }

    public function __debugInfo()
    {
        echo "__debugInfo вызван (при var_dump)<br>";
        return array('info' => 'данные для отладки');
    }
}