<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
$parameter_id = (!empty($_GET['parameter_id'])) ? htmlspecialchars($_GET['parameter_id']) : htmlspecialchars($_POST['parameter_id']);
$parameter = ParametersTable::get_parameter_by_id(intval($parameter_id));
$errors = ParameterActions::delete_number_parameter();
?>
<div class="container">
    <div class="row my-3">
        <div class="col fs-4">
            Удаление параметра (описание)
        </div>
        <div class="col d-flex justify-content-end">
            <a class="btn btn-success mb-3 px-5" href="../experiment_measurements.php">Назад</a>
        </div>
        <hr class="border-4 border-primary">
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col fs-4">
            Вы собираетесь удалить собираетесь удалить следующий измеряемый показатель (описание) без возможности восстановления:
        </div>
    </div>
</div>
<div class="container my-5">
    <div class="row">
        <div class="col">
            <table class="table">
                <thead>
                <tr>
                    <th  class="text-danger" scope="col">Наименование</th>
                    <th class="text-danger" scope="col">Единица измерения</th>
                    <th class="text-danger" scope="col">Тип параметра</th>
                    <th class="text-danger" scope="col">Описание</th>
                </tr>
                </thead>
                <tr>
                    <td>
                        <?= $parameter['name'] ?>
                    </td>
                    <td>
                        <?= $parameter['unit'] ?>
                    </td>
                    <td>
                        <?= ($parameter['is_categorical'] == 0) ? 'числовой' : 'категориальный' ?>
                    </td>
                    <td>
                        <?= $parameter['description'] ?>
                    </td>
                </tr>
            </table>
        </div>
        <div class="row">
            <div class="col">
                <span class="text-danger"><?= (!empty($errors)) ? $errors : '' ?></span>
            </div>
        </div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col fs-3">
            Удалить?
            <form action="delete_number_measurement.php" method="post">
                <input type="hidden" name="parameter_id"
                       value="<?= htmlspecialchars($parameter['parameter_id']) ?>">
                <button type="submit" class="btn btn-danger">Да</button>
                <a class="btn btn-success" href="../experiment_measurements.php">Нет</a>
            </form>
        </div>
    </div>
</div>