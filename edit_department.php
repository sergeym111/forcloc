<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
include '../../breadcrumbs.php';
$department_id = (!empty($_GET['department_id'])) ? htmlspecialchars($_GET['department_id']) : htmlspecialchars($_POST['department_id']) ;
$departments = DepartmentsTable::get_all_departments();
$department = DepartmentsTable::get_department_by_id(intval($department_id));
$errors = (!empty($_POST)) ? DepartmentActions::edit_department() : '';
?>
<div class="container">
    <div class="row d-flex my-3">
        <div class="col">
            <form method="post" action="edit_department.php">
                <input type="hidden" name="department_id" value="<?=htmlspecialchars($department_id)?>">
                <label class="form-label">Название отдела</label>
                <input class="form-control" name="department_name" type="text" placeholder="Введите значение"
                       value="<?= (!empty($_POST['department_name'])) ? htmlspecialchars($_POST['department_name']) : htmlspecialchars($department['department_name'])?>">
                <label class="form-label">Описание</label>
                    <input class="form-control" name="description" type="text" placeholder="Введите значение"
                           value="<?= (!empty($_POST['description'])) ? htmlspecialchars($_POST['description']) : htmlspecialchars($department['description'])?>">
                <div class="row">
                    <div class="col d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary my-3">Сохранить</button>
                        <a class="btn btn-success m-3" href="../department_processing.php">Назад</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col">

            <?php if ($errors): ?>
                <div class="text-danger fw-bold">При нажатии на кнопку "Сохранить" не должны быть пустыми поля:</div>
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
