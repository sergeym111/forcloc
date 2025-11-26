<?php
include 'header.php';
?>
<div class="container fs-4">
    <div class="row mt-3 mb-1">
        <div class="col">
            Главная страница
        </div>
    </div>
    <div class="rowd-flex mt-1 my-5">
        <hr class="border-4 border-primary">
    </div>
    <div>

    </div>
    <div class="row d-flex mt-1 my-5">
        <div class="col-4">
            <a class="btn btn-primary w-100 fs-5" href="admin_tools/admin_tools.php">Администрирование</a>
        </div>
        <div class="col fs-4">
            Административные функции (добавление пользователей, ролей, отделов, должностей)
        </div>
        <div class="div">
            <hr></div>
    </div>
    <div class="row d-flex mt-1 my-5">
        <div class="col-4">
            <a class="btn btn-primary w-100 fs-5" href="experiment_planning_tools/experiment_planning_tools.php">Планирование эксперимента</a>
        </div>
        <div class="col">
            Создание плана эксперимента (факторы, повторности, варианты)
        </div>
        <div class="div">
            <hr></div>
    </div>
    <div class="row d-flex mt-1 my-5">
        <div class="col-4">
            <a class="btn btn-primary w-100 fs-5" href="experiment_planning_tools/experiment_measurements.php">Перечень измеряемых показателей</a>
        </div>
        <div class="col">
            Создание и редактирование перечня измеряемых экспериментальных показателей
        </div>
        <div class="div">
            <hr></div>
    </div>
    <div class="row d-flex mt-1 my-5">
        <div class="col-4">
            <a class="btn btn-primary w-100 fs-5" href="analyses/analyses.php">Анализ данных</a>
        </div>
        <div class="col">
            Выборки данных, экспорт данных для анализа
        </div>
        <div class="div">
            <hr></div>
    </div>
</div>
<?php
include 'footer.php';
?>