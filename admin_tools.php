<?php
include '../header.php';
?>
<div class="container">
    <div class="row my-3">
        <div class="col fs-4">
            Администрирование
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
                    <a class="btn btn-primary w-100" href="user_processing.php">Пользователи</a>
                </div>
            </div>
            <div class="row my-1">
                <div class="col-4">
                    <a class="btn btn-primary w-100" href="position_processing.php">Должности</a>
                </div>
            </div>
            <div class="row my-1">
                <div class="col-4">
                    <a class="btn btn-primary w-100" href="role_processing.php">Роли</a>
                </div>
            </div>
            <div class="row my-1">
                <div class="col-4">
                    <a class="btn btn-primary w-100" href="department_processing.php">Отделы</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include '../footer.php';
?>
