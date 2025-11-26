<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
include '../../breadcrumbs.php';
$position_id = (!empty($_GET['position_id'])) ? htmlspecialchars($_GET['position_id']) : htmlspecialchars($_POST['position_id']) ;
echo $position_id;
$position = PositionsTable::get_position_by_id(intval($position_id));S
$errors = PositionActions::delete_position();
?>
<div class="container">
    <div class="row">
        <div class="col">
            Вы собираетесь удалить должность
            <span class="text-danger"><?=$position['position_name']?></span>
            без возможности восстановления
        </div>
    </div>
    <div class="row">
        <div class="col fs-3">
            Удалить?
            <form action="delete_position.php" method="post">
                <input type="hidden" name="position_id" value="<?=htmlspecialchars($position['position_id'])?>">
                <button type="submit" class="btn btn-danger">Да</button>
                <a class="btn btn-success" href="../position_processing.php">Нет</a>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <span class="text-danger"><?=(!empty($errors)) ? $errors : ''?></span>
        </div>
    </div>
</div>