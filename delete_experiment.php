<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
include '../../breadcrumbs.php';
$experiment_id = (!empty($_GET['experiment_id'])) ? htmlspecialchars($_GET['experiment_id']) : htmlspecialchars($_POST['experiment_id']) ;
//echo $experiment_id;
$experiment = ExperimentsTable::get_experiment_by_id(intval($experiment_id));
//print_r($experiment);
$errors = experimentActions::delete_experiment();
?>
<div class="container">
    <div class="row">
        <div class="col">
            Вы собираетесь удалить следующий эксперимент без возможности восстановления:
        </div>
    </div>
    <div class="row">
        <div class="col">
            <table class="table">
                <thead>
                <tr>
                    <th scope="col" class="w-25">Название</th>
                    <th scope="col">Описание</th>
                    <th scope="col">Дата начала</th>
                    <th scope="col">Дата окончания</th>
                </tr>
                </thead>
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
                </tr>
            </table>
        </div>
    </div>

</div>
<div class="container">
    <div class="row">
        <div class="col fs-3">
            Удалить?
            <form action="delete_experiment.php" method="post">
                <input type="hidden" name="experiment_id" value="<?=htmlspecialchars($experiment['experiment_id'])?>">
                <button type="submit" class="btn btn-danger">Да</button>
                <a class="btn btn-success" href="../experiment_planning_tools.php">Нет</a>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <span class="text-danger"><?=(!empty($errors)) ? $errors : ''?></span>
        </div>
    </div>
</div>