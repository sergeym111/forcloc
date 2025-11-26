<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../header.php';
$roles = RolesTable::get_all_roles();
include '../messageProcessing.php';
?>
<div class="container fixed-top bg-white">
    <div class="row d-flex my-3">
        <div class="col">
            <a class="btn btn-primary" href="role_processing/add_role.php">Добавить роль</a>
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
                    <th scope="col">Роль</th>
                    <th scope="col">Описание</th>
                    <th scope="col" class="text-center">Действие</th>
                </tr>
                </thead>
                <?php foreach ($roles as $role):?>
                    <tr>
                        <td>
                            <?=$role['role_name']?>
                        </td>
                        <td>
                            <?=$role['description']?>
                        </td>
                        <td class="text-center">
                            <a class="btn btn-success" href="role_processing/edit_role.php?role_id=<?=htmlspecialchars($role['role_id'])?>">Редактировать</a>
                            <a class="btn btn-danger" href="role_processing/delete_role.php?role_id=<?=htmlspecialchars($role['role_id'])?>">Удалить</a>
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
