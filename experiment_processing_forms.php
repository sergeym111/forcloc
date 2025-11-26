<?php
// Инициализация переменных
$number_of_factors = !empty($_GET['number_of_factors']) ? (int)$_GET['number_of_factors'] : 0;
$number_of_variants = !empty($_GET['number_of_variants']) ? (int)$_GET['number_of_variants'] : 0;
$number_of_replications = !empty($_GET['number_of_replications']) ? (int)$_GET['number_of_replications'] : 0;

$factors = [];
$variants = [];
$replications = [];

// Проверяем, были ли отправлены дополнительные данные
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Генерация массивов для факторов, вариантов и повторностей
    for ($i = 1; $i <= $number_of_factors; $i++) {
        $factors[$i] = $_GET['factor_' . $i] ?? '';
    }
    for ($j = 1; $j <= $number_of_variants; $j++) {
        $variants[$j] = $_GET['variant_' . $j] ?? '';
    }
    for ($k = 1; $k <= $number_of_replications; $k++) {
        $replications[$k] = $_GET['replication_' . $k] ?? $k; // Значение по умолчанию — порядковый номер
    }
}
?>
