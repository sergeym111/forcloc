<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../header.php';
$experiments = ExperimentsTable::get_all_experiments();
include '../messageProcessing.php';
?>
<div class="container">
    <div class="row my-3">
        <div class="col fs-4">
            Перечень экспериментов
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
                    <a class="btn btn-primary w-100" href="experiment_parameters.php">Новый эксперимент</a>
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
                    <th scope="col" class="w-25">Название</th>
                    <th scope="col">Описание</th>
                    <th scope="col">Дата начала</th>
                    <th scope="col">Дата окончания</th>
                    <th scope="col" class="text-center">Действие</th>
                </tr>
                </thead>
                <?php foreach ($experiments as $experiment):?>
                    <tr>
                        <td class="w-25">
                            <?=$experiment['experiment_name']?>
                        </td>
                        <td>
                            <?=$experiment['description']?>
                        </td>
                        <td>
                            <?=$experiment['start_date']?>
                        </td>
                        <td>
                            <?=$experiment['end_date']?>
                        </td>
                        <td class="text-center">
                            <div class="row">
                                <div class="col-auto"><a class="btn btn-success" href="experiment_identifier_processing/edit_experiment.php?experiment_id=<?=htmlspecialchars($experiment['experiment_id'])?>">Редактировать</a></div>
                                <div class="col-auto"><a class="btn btn-danger" href="experiment_identifier_processing/delete_experiment.php?experiment_id=<?=htmlspecialchars($experiment['experiment_id'])?>">Удалить</a></div>
                                <div class="col-auto"><a class="btn btn-info" href="experiment_plan.php?experiment_id=<?=htmlspecialchars($experiment['experiment_id'])?>">План эксперимента</a></div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach;?>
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
