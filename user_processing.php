<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../header.php';
$researchers = ResearchersTable::get_all_researchers();
include '../messageProcessing.php';
?>
<div class="container fixed-top bg-white">
    <div class="row d-flex my-3">
        <div class="col">
            <a class="btn btn-primary" href="user_processing/add_user.php">Добавить пользователя</a>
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
                    <th scope="col">Пользователь</th>
                    <th scope="col">Электронная почта</th>
                    <th scope="col">Должность</th>
                    <th scope="col">Роль в системе</th>
                    <th scope="col">Подразделение</th>
                    <th scope="col" class="text-center">Действие</th>
                </tr>
                </thead>
            <?php foreach ($researchers as $researcher):?>
                <tr>
                    <td>
                        <?=$researcher['researcher_name']?>
                    </td>
                    <td>
                        <?=$researcher['email']?>
                    </td>
                    <td>
                        <?=$researcher['position_name']?>
                    </td>
                    <td>
                        <?=$researcher['role_name']?>
                    </td>
                    <td>
                        <?=$researcher['department_name']?>
                    </td>
                    <td>
                        <a class="btn btn-success" href="user_processing/edit_user.php?researcher_id=<?=htmlspecialchars($researcher['researcher_id'])?>">Редактировать</a>
                        <a class="btn btn-danger" href="user_processing/delete_user.php?researcher_id=<?=htmlspecialchars($researcher['researcher_id'])?>">Удалить</a>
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
