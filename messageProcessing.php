<?php
// Обработка появления модального окна
$modalMessage = '';
if (!empty($_GET['add_success'])) {
    $modalMessage = 'Запись добавлена';
} elseif (!empty($_GET['delete_success'])) {
    $modalMessage = 'Запись удалена';
} elseif (!empty($_GET['edit_success'])) {
    $modalMessage = 'Запись изменена';
}
