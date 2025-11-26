<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
include '../../breadcrumbs.php';
$position_id = (!empty($_GET['position_id'])) ? htmlspecialchars($_GET['position_id']) : htmlspecialchars($_POST['position_id']) ;
$positions = PositionsTable::get_all_positions();
$position = PositionsTable::get_position_by_id(intval($position_id));
$errors = (!empty($_POST)) ? PositionActions::edit_position() : '';
?>
<div class="container">
    <div class="row d-flex my-3">
        <div class="col">
            <form method="post" action="edit_position.php">
                <input type="hidden" name="position_id" value="<?=htmlspecialchars($position_id)?>">
                <label class="form-label">Должность</label>
                <input class="form-control" name="position_name" type="text" placeholder="Введите значение"
                       value="<?= (!empty($_POST['position_name'])) ? htmlspecialchars($_POST['position_name']) : htmlspecialchars($position['position_name'])?>">
                <label class="form-label">Описание</label>
                <input class="form-control" name="description" type="text" placeholder="Введите значение"
                       value="<?= (!empty($_POST['description'])) ? htmlspecialchars($_POST['description']) : htmlspecialchars($position['description'])?>">
                <div class="row">
                    <div class="col d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary my-3">Сохранить</button>
                        <a class="btn btn-success m-3" href="../position_processing.php">Назад</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col">

            <?php if ($errors): ?>
                <div class="text-danger fw-bold">При нажатии на кнопку "Сохранить" не должны быть пустыми поля:</div>
                <?php foreach($errors as $error):?>
                    <div class="text-danger"><?php echo $error;?></div>
                <?php endforeach;?>
            <?php endif;?>
        </div>
    </div>
</div>
<?php
include '../../footer.php';
?>
