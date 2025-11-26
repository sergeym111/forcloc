<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
$parameter_id = $_GET['parameter_id'] ?? ($_POST['parameter_id'] ?? null);
$parameter = ParametersTable::get_parameter_by_id($parameter_id);
$parameter_name = $parameter['name'];
$categories = ParameterCategoriesTable::get_categories_by_parameter_id($parameter_id);
$errors = ParameterCategoriesActions::create_category($parameter_id);
include '../../messageProcessing.php';
?>
<div class="container">
    <div class="row my-3">
        <div class="col fs-4">
            Создание категорий (описание)
        </div>
        <div class="col d-flex justify-content-end">
            <a class="btn btn-success mb-3 px-5" href="add_categoriсal_measurement.php">Назад</a>
        </div>
        <hr class="border-4 border-primary">
    </div>
    <div class="row my-3">
        <div class="col fs-4">
            Категориальный параметр <?= htmlspecialchars($parameter_name) ?>
        </div>
    </div>
</div>
<div class="container">
    <div class="row d-flex my-3">
        <div class="col">
            <form method="post" action="add_categories.php">
                <input type="text" hidden name="parameter_id" value="<?= htmlspecialchars($parameter_id) ?>">
                <input type="text" hidden name="parameter_name" value="<?= htmlspecialchars($parameter_name) ?>">
                <label class="form-label">Наименование категории</label>
                <input class="form-control" name="name" type="text" placeholder="Введите значение"
                       value="<?= (!empty($_POST['name'])) ? htmlspecialchars($_POST['name']) : '' ?>">
                <label class="form-label">Описание</label>
                <input class="form-control" name="description" type="text-aria"
                       placeholder="Введите описание"
                       value="<?= (!empty($_POST['description'])) ? htmlspecialchars($_POST['description']) : '' ?>">
                <div class="row ">
                    <div class="col d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary mt-3">Добавить категорию</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="container">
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
<div class="container">
    <div class="row">
        <div class="col">
            <table class="table">
                <thead>
                <tr>
                    <th scope="col">ID категории</th>
                    <th scope="col">Категориальный параметр</th>
                    <th scope="col">Категория</th>
                    <th scope="col">Описание</th>
                    <th scope="col" class="text-center">Действие</th>
                </tr>
                </thead>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td>
                            <?= $category['category_id'] ?>
                        </td>
                        <td>
                            <?= $category['parameter_name'] ?>
                        </td>
                        <td>
                            <?= $category['category_name'] ?>
                        </td>
                        <td>
                            <?= $category['description'] ?>
                        </td>
                        <td class="text-center align-middle">
                            <div class="d-flex justify-content-center gap-2">
                                <a class="btn btn-success"
                                   href="edit_category.php">
                                    Редактировать
                                </a>
                                <a class="btn btn-danger"
                                   href="delete_category.php">
                                    Удалить
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>


<?php
include '../../footer.php';
include '../../message_wo_cleaning.php';
?>