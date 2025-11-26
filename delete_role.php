<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
include '../../breadcrumbs.php';
$role_id = (!empty($_GET['role_id'])) ? htmlspecialchars($_GET['role_id']) : htmlspecialchars($_POST['role_id']) ;
echo $role_id;
$role = RolesTable::get_role_by_id(intval($role_id));
print_r($role);
$errors = RoleActions::delete_role();
?>
<div class="container">
    <div class="row">
        <div class="col">
            Вы собираетесь удалить роль
            <span class="text-danger fw-bold"><?=$role['role_name']?></span>
            без возможности восстановления
        </div>
    </div>
    <div class="row">
        <div class="col fs-3">
            Удалить?
            <form action="delete_role.php" method="post">
                <input type="hidden" name="role_id" value="<?=htmlspecialchars($role['role_id'])?>">
                <button type="submit" class="btn btn-danger">Да</button>
                <a class="btn btn-success" href="../role_processing.php">Нет</a>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <span class="text-danger"><?=(!empty($errors)) ? $errors : ''?></span>
        </div>
    </div>
</div>