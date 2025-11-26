<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
$errors = ParameterActions::create_number_parameter();
?>
    <div class="container">
        <div class="row my-3">
            <div class="col fs-4">
                Добавление числового параметра (описание)
            </div>
            <div class="col d-flex justify-content-end">
                <a class="btn btn-success mb-3 px-5" href="../experiment_measurements.php">Назад</a>
            </div>
            <hr class="border-4 border-primary">
        </div>
    </div>
    <div class="container">
        <div class="row d-flex my-3">
            <div class="col">
                <form method="post" action="add_number_measurement.php">
                    <label class="form-label">Наименование параметра</label>
                    <input class="form-control" name="name" type="text" placeholder="Введите значение"
                           value="<?= (!empty($_POST['name'])) ? htmlspecialchars($_POST['name']) : '' ?>">
                    <label class="form-label">Единица измерения</label>
                    <input class="form-control" name="unit" type="text-aria" placeholder="Введите единицу измерения"
                           value="<?= (!empty($_POST['unit'])) ? htmlspecialchars($_POST['unit']) : '' ?>">
                    <input hidden class="form-control" name="is_categorical" type="text-aria"
                           value="0">
                    <label class="form-label">Описание</label>
                    <input class="form-control" name="description" type="text-aria" placeholder="Введите описание"
                           value="<?= (!empty($_POST['description'])) ? htmlspecialchars($_POST['description']) : '' ?>">
                    <div class="row ">
                        <div class="col d-flex justify-content-center">
                            <button type="submit" class="btn btn-primary mt-3">Добавить параметр</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <?php if ($errors): ?>
                    <?php foreach ($errors as $error): ?>
                        <div class="text-danger"><?php echo $error; ?></div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php
include '../../footer.php';
?>