<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
include '../../breadcrumbs.php';
$errors = PositionActions::create_position();
?>

<div class="container">
    <div class="row d-flex my-3">
        <div class="col">
            <form method="post" action="add_position.php">
                <label class="form-label">Должность</label>
                <input class="form-control" name="name" type="text" placeholder="Введите значение"
                       value="<?= (!empty($_POST['name'])) ? htmlspecialchars($_POST['name']) : ''?>">
                <label class="form-label">Описание должности</label>
                <input class="form-control" name="description" type="text-aria" placeholder="Введите значение"
                       value="<?= (!empty($_POST['description'])) ? htmlspecialchars($_POST['description']) : ''?>">
                <div class="row ">
                    <div class="col d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary mt-3">Добавить должность</button>
                        <a class="btn btn-success mt-3 ms-1" href="../position_processing.php">Назад</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <?php if ($errors): ?>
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
