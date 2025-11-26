<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../header.php';
include '../messageProcessing.php';
$experiment_description_errors = (!empty($_POST)) ? ExperimentActions::get_experiment_description_errors() : '';
//if (empty($parameters_errors) && (!empty($_POST))) {
//    header("Location: experiment_plan.php?" .
//        "number_of_factors=" . urlencode($_GET['number_of_factors']) . "&" .
//        "number_of_variants=" . urlencode($_GET['number_of_variants']) . "&" .
//        "number_of_replications=" . urlencode($_GET['number_of_replications']));
//    exit(); // Завершение выполнения скрипта
//}
?>

<div class="container bg-white">
    <div class="row my-3">
        <div class="col fs-4">
            Создание нового эксперимента
        </div>
        <div class="col d-flex justify-content-end">
            <a class="btn btn-success mb-3 px-5" href="experiment_planning_tools.php">Назад</a>
        </div>
        <hr class="border-4 border-primary">
    </div>

    <form method="post" action="experiment_parameters.php">
        <div class="row d-flex justify-content-around">
            <h5>Задайте параметры эксперимента</h5>
            <div class="row">
                <label class="form-label mt-3">Название эксперимента</label>
                <input class="form-control" name="experiment_name" type="text" placeholder="Введите название"
                       value="<?= (!empty($_POST['experiment_name'])) ? htmlspecialchars($_POST['experiment_name']) : ''?>">
            </div>
            <div class="row">
                <label class="form-label mt-3">Описание эксперимента</label>
                <input class="form-control" name="description" type="text" placeholder="Описание"
                       value="<?= (!empty($_POST['description'])) ? htmlspecialchars($_POST['description']) : ''?>">
            </div>
            <div class="row">
                <label class="form-label mt-3">Дата начала эксперимента</label>
                <input class="form-control" name="start_date" type="date"
                       value="<?= (!empty($_POST['start_date'])) ? htmlspecialchars($_POST['start_date']) : ''?>">
            </div>
            <div class="row">
                <label class="form-label mt-3">Дата завершения эксперимента</label>
                <input class="form-control" name="end_date" type="date"
                       value="<?= (!empty($_POST['end_date'])) ? htmlspecialchars($_POST['end_date']) : ''?>">
            </div>
            <div class="row">
                <div class="col d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary mt-3">Сохранить параметры эксперимента</button>
                </div>
            </div>
    </form>

    <div class="row">
        <div class="col">
            <?php if ($experiment_description_errors): ?>
                <?php foreach($experiment_description_errors as $error):?>
                    <div class="text-danger"><?php echo $error;?></div>
                <?php endforeach;?>
                <?php exit;?>
            <?php endif;?>
        </div>
    </div>
    <br>
</div>

<?php
include '../message.php';
include '../footer.php';
?>
