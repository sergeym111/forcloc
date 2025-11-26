<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $returned_data = ParameterActions::create_categorical_parameter();

    if (!empty($returned_data['parameter_id'])) {
        // Очистка POST-данных
        $_POST = [];
        // Редирект на страницу добавления категорий
        header("Location: add_categories.php?parameter_id=" . $returned_data['parameter_id'] . "&" . "parameter_name=" . $returned_data['parameter_name']);
        exit();
    }
}
$errors = $returned_data['errors'] ?? '';
$parameter_id = $returned_data['parameter_id'] ?? '';
?>
    <div class="container">
        <div class="row my-3">
            <div class="col fs-4">
                Добавление категориального параметра (описание)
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
                <form method="post" action="add_categoriсal_measurement.php">
                    <input hidden type="text" name="parameter_id" value="<?=htmlspecialchars($parameter_id)?>">
                    <label class="form-label">Наименование параметра</label>
                    <input class="form-control" name="name" type="text" placeholder="Введите значение"
                           value="<?= (!empty($_POST['name'])) ? htmlspecialchars($_POST['name']) : '' ?>">
                    <input hidden class="form-control" name="is_categorical" type="text-aria"
                           value="1">
                    <label class="form-label">Описание</label>
                    <input class="form-control" name="description" type="text-aria" placeholder="Введите описание"
                           value="<?= (!empty($_POST['description'])) ? htmlspecialchars($_POST['description']) : '' ?>">
                    <div class="row ">
                        <div class="col d-flex justify-content-center">
                            <button type="submit" class="btn btn-primary mt-3">Добавить параметр и перейти к созданию категорий</button>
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