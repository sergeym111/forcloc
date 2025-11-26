<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
include '../../breadcrumbs.php';
$role_id = (!empty($_GET['role_id'])) ? htmlspecialchars($_GET['role_id']) : htmlspecialchars($_POST['role_id']) ;
$roles = RolesTable::get_all_roles();
$role = RolesTable::get_role_by_id(intval($role_id));
$errors = (!empty($_POST)) ? RoleActions::edit_role() : '';
?>
<div class="container">
    <div class="row d-flex my-3">
        <div class="col">
            <form method="post" action="edit_role.php">
                <input type="hidden" name="role_id" value="<?=htmlspecialchars($role_id)?>">
                <label class="form-label">Роль</label>
                <input class="form-control" name="role_name" type="text" placeholder="Введите значение"
                       value="<?= (!empty($_POST['role_name'])) ? htmlspecialchars($_POST['role_name']) : htmlspecialchars($role['role_name'])?>">
                <label class="form-label">Описание</label>
                    <input class="form-control" name="description" type="text" placeholder="Введите значение"
                           value="<?= (!empty($_POST['description'])) ? htmlspecialchars($_POST['description']) : htmlspecialchars($role['description'])?>">
                <div class="row">
                    <div class="col d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary my-3">Сохранить</button>
                        <a class="btn btn-success m-3" href="../role_processing.php">Назад</a>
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
