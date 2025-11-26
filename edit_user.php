<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
include '../../breadcrumbs.php';
$roles = RolesTable::get_all_roles();
$positions = PositionsTable::get_all_positions();
$departments = DepartmentsTable::get_all_departments();
$researcher_id = (!empty($_GET['researcher_id'])) ? htmlspecialchars($_GET['researcher_id']) : htmlspecialchars($_POST['researcher_id']);
$researcher = ResearchersTable::get_researcher_by_id(intval($researcher_id));
$errors = (!empty($_POST)) ? ResearcherActions::edit_researcher() : '';
?>
<div class="container">
    <div class="row d-flex my-3">
        <div class="col">
            <form method="post" action="edit_user.php">
                <input type="hidden" name="researcher_id" value="<?=htmlspecialchars($researcher_id)?>">
                <label class="form-label">Фамилия Имя Отчество</label>
                <input class="form-control" name="name" type="text" placeholder="Введите значение"
                       value="<?= (!empty($_POST['name'])) ? htmlspecialchars($_POST['name']) : htmlspecialchars($researcher['name'])?>">
                <label class="form-label">E-mail</label>
                <input class="form-control" name="email" type="text" placeholder="Введите значение"
                       value="<?= (!empty($_POST['email'])) ? htmlspecialchars($_POST['email']) : htmlspecialchars($researcher['email'])?>">
                <label class="form-label">Должность</label>
                <select name="position" class="form-select">
                    <option value=""> Выберите должность </option>
                    <?php foreach($positions as $position):?>
                        <option value="<?=$position['position_id']?>"
                            <?php
                                if (empty($_POST['position']) && $position['position_id']==$researcher['position_id']) {
                                    echo 'selected';
                                } elseif (!empty($_POST['position']) && ($position['position_id']==$_POST['position'])) {
                                    echo 'selected';
                                } else {
                                    echo '';
                                }
                            ?>
                        >
                            <?=$position['position_name']?>
                        </option>
                    <?php endforeach;?>
                </select>
                <label class="form-label">Роль в системе</label>
                <select name="role" class="form-select">
                    <option value=""> Выберите роль </option>
                    <?php foreach($roles as $role):?>
                        <option value="<?=$role['role_id']?>"
                            <?php
                                if (empty($_POST['role']) && $role['role_id']==$researcher['role_id']) {
                                    echo 'selected';
                                } elseif (!empty($_POST['role']) && ($role['role_id']==$_POST['role'])) {
                                    echo 'selected';
                                } else {
                                    echo '';
                                }
                            ?>
                        >
                            <?=$role['role_name'] . " - " .  $role['description']?>
                        </option>
                    <?php endforeach;?>
                </select>
                <label class="form-label">Отдел</label>
                <select name="department" class="form-select">
                    <option value=""> Выберите отдел </option>
                    <?php foreach($departments as $department):?>
                        <option value="<?=$department['department_id']?>"
                            <?php
                                if (empty($_POST['department']) && $department['department_id']==$researcher['department_id']) {
                                    echo 'selected';
                                } elseif (!empty($_POST['department']) && ($department['department_id']==$_POST['department'])) {
                                    echo 'selected';
                                } else {
                                    echo '';
                                }
                            ?>
                        >
                            <?=$department['department_name'] . " - " .  $department['description']?>
                        </option>
                    <?php endforeach;?>
                </select>
                <label class="form-label">Пароль</label>
                <input class="form-control" name="password" type="password" placeholder="Введите значение">
                <div class="row">
                    <div class="col d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary my-3">Сохранить</button>
                        <a class="btn btn-success m-3" href="../user_processing.php">Назад</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <?php if ($errors): ?>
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