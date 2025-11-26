<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
$parameter_id = (!empty($_GET['parameter_id']) && isset($_GET['parameter_id'])) ? htmlspecialchars($_GET['parameter_id']) : htmlspecialchars($_POST['parameter_id']);
$categories = ParameterCategoriesTable::get_categories_by_parameter_id($parameter_id);
$parameter = empty($_POST) ? ParametersTable::get_parameter_by_id(intval($parameter_id)) : $_POST;
include '../../messageProcessing.php';
?>
<div class="container">
    <div class="row my-3">
        <div class="col-9 fs-4">
            Вы просматриваете сведения о категориальном измеряемом показателе
        </div>
        <div class="col d-flex justify-content-end">
            <a class="btn btn-success mb-3 px-5" href="../experiment_measurements.php">Назад</a>
        </div>
        <hr class="border-4 border-primary">
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col">
            <div class="col-4">
                <a class="btn btn-primary w-100" href="add_categories.php?parameter_id=<?=htmlspecialchars($parameter_id)?>">Добавить категорию</a>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <table class="table">
                <thead>
                <tr>
                    <th scope="col">Категориальный показатель</th>
                    <th scope="col">Категория</th>
                    <th scope="col">Описание</th>
                    <th scope="col" class="text-center">Действие</th>
                </tr>
                </thead>
                <?php foreach ($categories as $category):?>
                    <tr>
                        <td>
                            <?=htmlspecialchars($category['parameter_name'])?>
                        </td>
                        <td>
                            <?=htmlspecialchars($category['category_name'])?>
                        </td>
                        <td>
                            <?=htmlspecialchars($category['description'])?>
                        </td>
                        <td class="text-center align-middle">
                            <div class="d-flex justify-content-center gap-2">
                                <a class="btn btn-success"
                                   href="edit_category.php?category_id=<?=$category['category_id']?>">
                                    Редактировать
                                </a>
                                <a class="btn btn-danger"
                                   href="delete_category.php">
                                    Удалить
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach;?>
            </table>
        </div>
    </div>
</div>
<?php
include '../../footer.php';
include '../../message_wo_cleaning.php';
?>