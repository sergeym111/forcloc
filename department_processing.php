<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../header.php';
$departments = DepartmentsTable::get_all_departments();
include '../messageProcessing.php';
?>
<div class="container fixed-top bg-white">
    <div class="row d-flex my-3">
        <div class="col">
            <a class="btn btn-primary" href="department_processing/add_department.php">Добавить отдел</a>
            <a class="btn btn-secondary" href="admin_tools.php">Назад</a>
        </div>
    </div>
</div>
<div class="container" style="margin-top: 5%;">
    <div class="row">
        <div class="col">
            <table class="table">
                <thead>
                <tr>
                    <th scope="col">Название отдела</th>
                    <th scope="col">Описание</th>
                    <th scope="col" class="text-center">Действие</th>
                </tr>
                </thead>
                <?php foreach ($departments as $department):?>
                    <tr>
                        <td>
                            <?=$department['department_name']?>
                        </td>
                        <td>
                            <?=$department['description']?>
                        </td>
                        <td class="text-center">
                            <a class="btn btn-success" href="department_processing/edit_department.php?department_id=<?=htmlspecialchars($department['department_id'])?>">Редактировать</a>
                            <a class="btn btn-danger" href="department_processing/delete_department.php?department_id=<?=htmlspecialchars($department['department_id'])?>">Удалить</a>
                        </td>
                    </tr>
                <?php endforeach;?>
        </div>
    </div>
</div>

<?php
include '../message.php';
include '../footer.php';
?>
