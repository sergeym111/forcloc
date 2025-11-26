<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
$parameter_id = (!empty($_GET['parameter_id']) && isset($_GET['parameter_id'])) ? htmlspecialchars($_GET['parameter_id']) : htmlspecialchars($_POST['parameter_id']);
$parameter = empty($_POST) ? ParametersTable::get_parameter_by_id(intval($parameter_id)): $_POST;
$errors = (!empty($_POST)) ? ParameterActions::edit_number_parameter($parameter_id) : '';
?>
    <div class="container">
        <div class="row my-3">
            <div class="col fs-4">
                Редактирование числового параметра (описание)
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
                <form method="post" action="edit_number_measurement.php">
                    <input hidden type="text" name="parameter_id" value="<?=htmlspecialchars($parameter_id)?>">
                    <label class="form-label">Наименование параметра</label>
                    <input class="form-control" name="name" type="text" placeholder="Введите значение"
                           value="<?= (!empty($parameter['name'])) ? htmlspecialchars($parameter['name']) : '' ?>">
                    <label class="form-label">Единица измерения</label>
                    <input class="form-control" name="unit" type="text-aria" placeholder="Введите единицу измерения"
                           value="<?= (!empty($parameter['unit'])) ? htmlspecialchars($parameter['unit']) : '' ?>">
                    <input hidden class="form-control" name="is_categorical" type="text-aria"
                           value="0">
                    <label class="form-label">Описание</label>
                    <input class="form-control" name="description" type="text-aria" placeholder="Введите описание"
                           value="<?= (!empty($parameter['description'])) ? htmlspecialchars($parameter['description']) : '' ?>">
                    <div class="row ">
                        <div class="col d-flex justify-content-center">
                            <button type="submit" class="btn btn-primary mt-3">Изменить параметр</button>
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