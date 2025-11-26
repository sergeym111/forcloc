<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
$category_id = $_GET['category_id'] ?? '';
$category_name = $_GET['category_name'] ?? '';
$errors = ParameterCategoriesActions::delete_category($category_id);
include '../../messageProcessing.php';
?>
<div class="container">
    <div class="row my-3">
        <div class="col fs-4">
            Удаление параметра (описание)
        </div>
        <div class="col d-flex justify-content-end">
            <a class="btn btn-success mb-3 px-5" href="../experiment_measurements.php">Назад</a>
        </div>
        <hr class="border-4 border-primary">
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col fs-4">
            Вы собираетесь удалить собираетесь удалить следующий параметр (описание) без возможности восстановления:
        </div>
    </div>
</div>
