<?php
/**
 * Конфигурация сайта кофейни «Утренний Зерно»
 */

$siteName = "Утренний Зерно";
$siteUrl = "http://localhost/variant-1-coffee";
$phone = "+7 (999) 123-45-67";
$email = "info@utrenniy-zerno.ru";
$address = "г. Москва, ул. Кофейная, 15";
$workHours = "Пн–Вс: 08:00–22:00";

// Меню кофейни
$menuItems = [
    ['name' => 'Эспрессо', 'price' => 150, 'desc' => 'Классический крепкий кофе'],
    ['name' => 'Капучино', 'price' => 220, 'desc' => 'С молочной пенкой'],
    ['name' => 'Латте', 'price' => 240, 'desc' => 'Мягкий кофе с молоком'],
    ['name' => 'Раф', 'price' => 280, 'desc' => 'Со сливками и ванилью'],
    ['name' => 'Круассан', 'price' => 180, 'desc' => 'Свежая выпечка'],
    ['name' => 'Чизкейк', 'price' => 250, 'desc' => 'Домашний десерт'],
];

// Вспомогательная функция для меню
function renderNav() {
    return '
        <div class="menu">
            <a href="index.php">Главная</a>
            <a href="menu.php">Меню</a>
            <a href="about.php">О нас</a>
            <a href="contacts.php">Контакты</a>
        </div>
    ';
}