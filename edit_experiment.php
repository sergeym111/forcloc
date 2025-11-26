<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
//include '../../breadcrumbs.php';
$experiment_id = (!empty($_GET['experiment_id'])) ? htmlspecialchars($_GET['experiment_id']) : htmlspecialchars($_POST['experiment_id']) ;
var_dump($experiment_id);
$experiments = ExperimentsTable::get_all_experiments();
$experiment = ExperimentsTable::get_experiment_by_id(intval($experiment_id));
$errors = (!empty($_POST)) ? ExperimentActions::edit_experiment() : '';
?>
<div class="container bg-white">
    <div class="row my-3">
        <div class="col fs-4">
            Редактирование параметров эксперимента
        </div>
        <div class="col d-flex justify-content-end">
            <a class="btn btn-success mb-3 px-5" href="../experiment_planning_tools.php">Назад</a>
        </div>
        <hr class="border-4 border-primary">
    </div>
</div>
<div class="container">
    <div class="row d-flex my-3">
        <div class="col">
            <form method="post" action="edit_experiment.php">
                <div class="row d-flex justify-content-around">
                    <h5>Измените параметры эксперимента</h5>
                    <div class="row">
                        <input type="hidden" name="experiment_id" value="<?=htmlspecialchars($experiment_id)?>">
                        <label class="form-label mt-3">Название эксперимента</label>
                        <input class="form-control" name="experiment_name" type="text" placeholder="Введите название"
                               value="<?= (!empty($experiment['experiment_name'])) ? htmlspecialchars($experiment['experiment_name']) : htmlspecialchars($_POST['experiment_name'])?>">
                    </div>
                    <div class="row">
                        <label class="form-label mt-3">Описание эксперимента</label>
                        <input class="form-control" name="description" type="text" placeholder="Описание"
                               value="<?= (!empty($experiment['description'])) ? htmlspecialchars($experiment['description']) : htmlspecialchars($_POST['description'])?>">
                    </div>
                    <div class="row">
                        <label class="form-label mt-3">Дата начала эксперимента</label>
                        <input class="form-control" name="start_date" type="date"
                               value="<?= (!empty($experiment['start_date'])) ? htmlspecialchars($experiment['start_date']) : htmlspecialchars($_POST['start_date'])?>">
                    </div>
                    <div class="row">
                        <label class="form-label mt-3">Дата завершения эксперимента</label>
                        <input class="form-control" name="end_date" type="date"
                               value="<?= (!empty($experiment['end_date'])) ? htmlspecialchars($experiment['end_date']) : htmlspecialchars($_POST['end_date'])?>">
                    </div>
                    <div class="row">
                        <div class="col d-flex justify-content-center">
                            <button type="submit" class="btn btn-primary mt-3">Изменить параметры эксперимента</button>
                        </div>
                    </div>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <?php if ($errors): ?>
                <div class="text-danger fw-bold">При сохранении не должны быть пустыми поля:</div>
                <?php foreach($errors as $error):?>
                    <div class="text-danger"><?php echo $error;?></div>
                <?php endforeach;?>
            <?php endif;?>
        </div>
    </div>
</div>
<?php
include '../../footer.php';
?>
