<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
include '../../breadcrumbs.php';
$department_id = (!empty($_GET['department_id'])) ? htmlspecialchars($_GET['department_id']) : htmlspecialchars($_POST['department_id']) ;
$department = DepartmentsTable::get_department_by_id(intval($department_id));
$errors = DepartmentActions::delete_department();
?>
<div class="container">
    <div class="row">
        <div class="col">
            Вы собираетесь удалить роль
            <span class="text-danger fw-bold"><?=$department['department_name']?></span>
            без возможности восстановления
        </div>
    </div>
    <div class="row">
        <div class="col fs-3">
            Удалить?
            <form action="delete_department.php" method="post">
                <input type="hidden" name="department_id" value="<?=htmlspecialchars($department['department_id'])?>">
                <button type="submit" class="btn btn-danger">Да</button>
                <a class="btn btn-success" href="../department_processing.php">Нет</a>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <span class="text-danger"><?=(!empty($errors)) ? $errors : ''?></span>
        </div>
    </div>
</div>