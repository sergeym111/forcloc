<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../../header.php';
include '../../breadcrumbs.php';
$researcher_id = (!empty($_GET['researcher_id'])) ? htmlspecialchars($_GET['researcher_id']) : htmlspecialchars($_POST['researcher_id']) ;
$researcher = ResearchersTable::get_researcher_by_id(intval($researcher_id));
$errors = ResearcherActions::delete_researcher();
?>
<div class="container">
    <div class="row">
        <div class="col">
            Вы собираетесь удалить пользователя
            <span class="text-danger"><?=$researcher['name']?></span> (<?=$researcher['email']?>)
            без возможности восстановления
        </div>
    </div>
    <div class="row">
        <div class="col fs-3">
            Удалить?
            <form action="delete_user.php" method="post">
                <input type="hidden" name="researcher_id" value="<?=htmlspecialchars($researcher['researcher_id'])?>">
                <button type="submit" class="btn btn-danger">Да</button>
                <a class="btn btn-success" href="../user_processing.php">Нет</a>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <span class="text-danger"><?=(!empty($errors)) ? $errors : ''?></span>
        </div>
    </div>
</div>