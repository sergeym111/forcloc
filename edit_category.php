<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
$category_id = $_GET['category_id'] ?? $_POST['category_id'] ?? '';
$category = ParameterCategoriesTable::get_category_by_id($category_id);
$parameter_id = $category['parameter_id'];
$parameter = ParametersTable::get_parameter_by_id($parameter_id);
$parameter_name = $parameter['name'];
$errors = (!empty($_POST)) ? ParameterCategoriesActions::edit_category() : '';
include '../../messageProcessing.php';
?>
<div class="container">
    <div class="row my-3">
        <div class="col fs-4">
            Редактирование описания категории
        </div>
        <div class="col d-flex justify-content-end">
              <a class="btn btn-success mb-3 px-5" href="view_categorical_measurement.php?parameter_id=<?=$parameter_id?>">Назад</a>
        </div>
        <hr class="border-4 border-primary">
    </div>
    <div class="row my-3">
        <div class="col fs-3">
            Показатель "<?= htmlspecialchars($parameter_name) ?>"
        </div>
    </div>
    <div class="row my-3">
        <div class="col fs-4 text-success">
            Категория "<?= htmlspecialchars($category['name']) ?>"
        </div>
    </div>
</div>
<div class="container">
    <div class="row d-flex my-3">
        <div class="col">
            <form method="post" action="edit_category.php">
                <input type="text" hidden name="parameter_id" value="<?= htmlspecialchars($parameter_id) ?>">
                <input type="text" hidden name="category_id" value="<?= htmlspecialchars($category_id) ?>">
                <label class="form-label">Измените наименование категории</label>
                <input class="form-control" name="name" type="text" placeholder="Введите значение"
                       value="<?= $_POST['name'] ?? $category['name'] ?>">
                <label class="form-label mt-3">Измените описание</label>
                <input class="form-control" name="description" type="text-aria"
                       placeholder="Введите описание"
                       value="<?= $_POST['description'] ?? $category['description'] ?>">
                <div class="row">
                    <div class="col d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary mt-3">Добавить категорию</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include '../../footer.php';
include '../../message_wo_cleaning.php';
?>