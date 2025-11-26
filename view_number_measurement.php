<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
$parameter_id = (!empty($_GET['parameter_id']) && isset($_GET['parameter_id'])) ? htmlspecialchars($_GET['parameter_id']) : htmlspecialchars($_POST['parameter_id']);
$parameter = empty($_POST) ? ParametersTable::get_parameter_by_id(intval($parameter_id)): $_POST;
?>
<div class="container">
    <div class="row my-3">
        <div class="col-9 fs-4">
            Вы просматриваете сведения о численном измеряемом показателе
        </div>
        <div class="col d-flex justify-content-end">
            <a class="btn btn-success mb-3 px-5" href="../experiment_measurements.php">Назад</a>
        </div>
        <hr class="border-4 border-primary">
    </div>
    <div class="container my-5">
        <div class="row">
            <div class="col">
                <table class="table">
                    <thead>
                    <tr>
                        <th class="text-primary" scope="col">Наименование</th>
                        <th class="text-primary" scope="col">Единица измерения</th>
                        <th class="text-primary" scope="col">Тип параметра</th>
                        <th class="text-primary" scope="col">Описание</th>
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

    <div class="row d-flex my-3">
        <div class="col">
            <div class="row my-1 justify-content-center">
                <div class="col-4">
                    <a class="btn btn-success w-100" href="edit_number_measurement.php?parameter_id=<?=htmlspecialchars($parameter['parameter_id'])?>">Редактировать</a>
                </div>
                <div class="col-4">
                    <a class="btn btn-danger w-100" href="delete_number_measurement.php?parameter_id=<?=htmlspecialchars($parameter['parameter_id'])?>">Удалить</a>
                </div>
            </div>
        </div>
    </div>
</div>
