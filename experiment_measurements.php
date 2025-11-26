<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../header.php';
include '../messageProcessing.php';
$parameters = ParametersTable::get_all_parameters();
?>
<div class="container">
    <div class="row my-3">
        <div class="col fs-4">
            Общий перечень измеряемых параметров
        </div>
        <div class="col d-flex justify-content-end">
            <a class="btn btn-success mb-3 px-5" href="../mainPage.php">Назад</a>
        </div>
        <hr class="border-4 border-primary">
    </div>
    <div class="row d-flex my-3">
        <div class="col">
            <div class="row my-1">
                <div class="col-4">
                    <a class="btn btn-primary w-100" href="experiment_measurements/add_number_measurement.php">Задать новый числовой параметр</a>
                </div>
                <div class="col-4">
                    <a class="btn btn-primary w-100" href="experiment_measurements/add_categoriсal_measurement.php">Задать новый категориальный параметр</a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col">
            <table class="table">
                <thead>
                <tr>
                    <th scope="col">Наименование</th>
                    <th scope="col">Единица измерения</th>
                    <th scope="col">Тип параметра</th>
                    <th scope="col">Описание</th>
                    <th scope="col" class="text-center">Действие</th>
                </tr>
                </thead>
                <?php foreach ($parameters as $parameter):?>
                    <tr>
                        <td>
                            <?=$parameter['name']?>
                        </td>
                        <td>
                            <?=$parameter['unit']?>
                        </td>
                        <td>
                            <?=($parameter['is_categorical'] == 0) ? 'числовой' : 'категориальный'?>
                        </td>
                        <td>
                            <?=$parameter['description']?>
                        </td>
                        <td class="text-center align-middle">
                            <div class="d-flex justify-content-center gap-2">
                                <a class="btn btn-info"
                                   href="experiment_measurements/<?=($parameter['is_categorical'] == 0 ? 'view_number_measurement.php' : 'view_categorical_measurement.php')?>?parameter_id=<?=htmlspecialchars($parameter['parameter_id'])?>">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a class="btn btn-success"
                                   href="experiment_measurements/<?=($parameter['is_categorical'] == 0 ? 'edit_number_measurement.php' : 'edit_categorical_measurement.php')?>?parameter_id=<?=htmlspecialchars($parameter['parameter_id'])?>">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a class="btn btn-danger"
                                   href="experiment_measurements/<?=($parameter['is_categorical'] == 0 ? 'delete_number_measurement.php' : 'delete_categorical_measurement.php')?>?parameter_id=<?=htmlspecialchars($parameter['parameter_id'])?>">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach;?>
            </table>
        </div>
    </div>
    <div class="row">
        <div class="col">

        </div>
    </div>
</div>
<?php
include '../message.php';
include '../footer.php';
?>
