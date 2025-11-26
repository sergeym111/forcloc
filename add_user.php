<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
include '../../breadcrumbs.php';
$roles = RolesTable::get_all_roles();
$positions = PositionsTable::get_all_positions();
$departments = DepartmentsTable::get_all_departments();
$errors = ResearcherActions::add_researcher();
?>
    <div class="container">
        <div class="row d-flex my-3">
            <div class="col">
                <form method="post" action="add_user.php">
                    <label class="form-label">Фамилия Имя Отчество</label>
                    <input class="form-control" name="name" type="text" placeholder="Введите значение"
                           value="<?= (!empty($_POST['name'])) ? htmlspecialchars($_POST['name']) : ''?>">
                    <label class="form-label">E-mail</label>
                    <input class="form-control" name="email" type="text" placeholder="Введите значение"
                           value="<?= (!empty($_POST['email'])) ? htmlspecialchars($_POST['email']) : ''?>">
                    <label class="form-label">Должность</label>
                    <select name="position" class="form-select">
                        <option value=""> Выберите должность </option>
                        <?php foreach($positions as $position):?>
                            <option value="<?=$position['position_id']?>" <?=(!empty($_POST['position']) && ($position['position_id']==$_POST['position']) ? 'selected' : '' )?>>
                                <?=$position['position_name']?>
                            </option>
                        <?php endforeach;?>
                    </select>
                    <label class="form-label">Роль в системе</label>
                    <select name="role" class="form-select">
                        <option value=""> Выберите роль </option>
                        <?php foreach($roles as $role):?>
                            <option value="<?=$role['role_id']?>" <?=(!empty($_POST['role']) && ($role['role_id']==$_POST['role']) ? 'selected' : '' )?>>
                                <?=$role['role_name'] . " - " .  $role['description']?>
                            </option>
                        <?php endforeach;?>
                    </select>
                    <label class="form-label">Отдел</label>
                    <select name="department" class="form-select">
                        <option value=""> Выберите отдел </option>
                        <?php foreach($departments as $department):?>
                            <option value="<?=$department['department_id']?>" <?=(!empty($_POST['department']) && ($department['department_id']==$_POST['department']) ? 'selected' : '' )?>>
                                <?=$department['department_name'] . " - " .  $department['description']?>
                            </option>
                        <?php endforeach;?>
                    </select>
                    <label class="form-label">Пароль</label>
                    <input class="form-control" name="password" type="password" placeholder="Введите значение">
                    <div class="row ">
                        <div class="col d-flex justify-content-center">
                            <button type="submit" class="btn btn-primary m-3">Добавить пользователя</button>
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