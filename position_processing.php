<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../header.php';
$positions = PositionsTable::get_all_positions();
include '../messageProcessing.php';
?>
<div class="container fixed-top bg-white">
    <div class="row d-flex my-3">
        <div class="col">
            <a class="btn btn-primary" href="position_processing/add_position.php">Добавить должность</a>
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
                    <th scope="col">Должность</th>
                    <th scope="col">Описание</th>
                    <th scope="col" class="text-center">Действие</th>
                </tr>
                </thead>
                <?php foreach ($positions as $position):?>
                    <tr>
                        <td>
                            <?=$position['position_name']?>
                        </td>
                        <td>
                            <?=$position['description']?>
                        </td>
                        <td class="text-center">
                            <a class="btn btn-success" href="position_processing/edit_position.php?position_id=<?=htmlspecialchars($position['position_id'])?>">Редактировать</a>
                            <a class="btn btn-danger" href="position_processing/delete_position.php?position_id=<?=htmlspecialchars($position['position_id'])?>">Удалить</a>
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