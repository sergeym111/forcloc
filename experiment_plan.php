<?php
//echo '<pre>';
//print_r($_POST);
//echo '</pre>';
//echo '<pre>';
//print_r($_GET);
//echo '</pre>';
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
include '../header.php';
include '../../.core/experiment_processing_forms.php';
$experiment_id = !empty($_GET['experiment_id']) ? htmlspecialchars($_GET['experiment_id']) : htmlspecialchars($_POST['experiment_id']);
$plots = ($experiment_id === '') ? [] : PlotsTable::get_plots_by_id($experiment_id);
$experiment = ($experiment_id === '') ? [] : ExperimentsTable::get_experiment_by_id($experiment_id);
if (empty($plots)) {
    if (isset($_POST['number_of_factors']) && isset($_POST['number_of_variants']) && isset($_POST['number_of_variants'])) {
        $plan_parameters_errors = ExperimentActions::get_plan_parameters_errors(); // Получаем ошибки
    }
    $number_of_factors = isset($_POST['number_of_factors']) ? (int)$_POST['number_of_factors'] : 0;
    $number_of_variants = isset($_POST['number_of_variants']) ? (int)$_POST['number_of_variants'] : 0;
    $number_of_replications = isset($_POST['number_of_replications']) ? (int)$_POST['number_of_replications'] : 0;

    $show_second_step = ($number_of_factors > 0 && $number_of_variants > 0 && $number_of_replications > 0);
    $errors = ExperimentActions::create_experiment_plan($experiment_id);
} //echo '<pre>';
//print_r($_POST);
//echo '</pre>';

?>

<div class="container">
    <div class="row my-3">
        <div class="col fs-4">
            Планирование эксперимента
        </div>
        <div class="col d-flex justify-content-end">
            <a class="btn btn-success mb-3 px-5" href="experiment_planning_tools.php">Назад</a>
        </div>
        <hr class="border-4 border-primary">
    </div>
</div>
<?php if (empty($plots)): ?>

    <div class="container">
        <div class="row">
            <h5>
                Для этого эксперимента еще не создан план <br>
                <?php if (!isset($number_of_factors, $number_of_variants, $number_of_replications)): ?>
                    Задайте параметры плана:
                <?php endif; ?>
            </h5>
        </div>
    </div>


    <form method="post" action="experiment_plan.php">
        <!-- Первый этап: ввод количества факторов, вариантов и повторностей -->
        <div class="container">
            <div class="row">
                <div class="col">
                    <input type="hidden" name="experiment_id" value="<?= htmlspecialchars($experiment_id) ?>">
                    <label class="form-label mt-3">Количество факторов</label>
                    <input class="form-control" name="number_of_factors" type="text" placeholder="Введите значение"
                           value="<?= htmlspecialchars($_POST['number_of_factors'] ?? '') ?>">
                </div>
                <div class="col">
                    <label class="form-label mt-3">Количество вариантов</label>
                    <input class="form-control" name="number_of_variants" type="text" placeholder="Введите значение"
                           value="<?= htmlspecialchars($_POST['number_of_variants'] ?? '') ?>">
                </div>
                <div class="col">
                    <label class="form-label mt-3">Количество повторностей</label>
                    <input class="form-control" name="number_of_replications" type="text" placeholder="Введите значение"
                           value="<?= htmlspecialchars($_POST['number_of_replications'] ?? '') ?>">
                </div>
                <button type="submit" class="btn btn-primary my-3">Задать параметры</button>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col">
                    <?php if (isset($plan_parameters_errors) && !empty($plan_parameters_errors)): ?>
                        <div class="text-danger mt-3">
                            <?php foreach ($plan_parameters_errors as $error): ?>
                                <div class="mb-2"><?= htmlspecialchars($error) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col">

                    <?php if (isset($errors) && !empty($errors)): ?>
                        <h5>Ошибки заполнения!</h5> Не заполнены следующие поля:
                                                    <!-- Модальное окно -->
                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                             aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title text-danger" id="exampleModalLabel">Сообщение об
                                            ошибках</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Закрыть"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Проверьте ошибки заполнения!</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            Закрыть
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php foreach ($errors as $div): ?>
                            <?php foreach ($div as $error): ?>
                                <div class="text-danger"><?php echo $error; ?></div>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Второй этап: ввод данных факторов, вариантов и повторностей -->
        <?php if ($show_second_step): ?>
            <div class="container">
                <!-- Динамически генерируемые поля для факторов -->
                <?php if ($number_of_factors > 0): ?>
                    <div class="row mt-4">
                        <h5 class="text-success">Введите данные факторов</h5>
                        <?php for ($i = 1; $i <= $number_of_factors; $i++): ?>
                            <div class="mb-3">
                                <label class="form-label w-100 border border-success border-opacity-25 p-2 d-inline-block bg-success bg-opacity-25 rounded">Фактор <?= $i ?></label><br>
                                <label for="">Название</label>
                                <input class="form-control" name="factor_names[]" type="text"
                                       value="<?= htmlspecialchars($_POST['factor_names'][$i - 1] ?? '') ?>"
                                       placeholder="Название фактора">
                                <label for="">Описание</label>
                                <input class="form-control" name="factor_descriptions[]" type="text"
                                       value="<?= htmlspecialchars($_POST['factor_descriptions'][$i - 1] ?? '') ?>"
                                       placeholder="Описание">
                            </div>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>

                <!-- Динамически генерируемые поля для вариантов -->
                <?php if ($number_of_variants > 0): ?>
                    <div class="row mt-4">
                        <h5 class="text-warning">Введите данные вариантов</h5>
                        <?php for ($j = 1; $j <= $number_of_variants; $j++): ?>
                            <div class="mb-3">
                                <label class="form-label w-100 border border-warning border-opacity-25 p-2 d-inline-block bg-warning bg-opacity-25 rounded">Вариант <?= $j ?></label><br>
                                <label for="">Название варианта</label>
                                <input class="form-control" name="variant_names[]" type="text"
                                       value="<?= htmlspecialchars($_POST['variant_names'][$j - 1] ?? '') ?>"
                                       placeholder="Название варианта">
                                <label for="">Описание</label>
                                <input class="form-control" name="variant_descriptions[]" type="text"
                                       value="<?= htmlspecialchars($_POST['variant_descriptions'][$j - 1] ?? '') ?>"
                                       placeholder="Описание">
                            </div>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>

                <!-- Динамически генерируемые поля для повторностей -->
                <?php if ($number_of_replications > 0): ?>
                    <div class="row mt-4">
                        <h5 class="text-info">Введите данные повторностей</h5>
                        <?php for ($k = 1; $k <= $number_of_replications; $k++): ?>
                            <div class="mb-3">
                                <label class="form-label w-100 border border-info border-opacity-25 p-2 d-inline-block bg-info bg-opacity-25 rounded">Повторность <?= $k ?></label>
                                <input class="form-control" name="replications[]" type="text"
                                       value="<?= htmlspecialchars($_POST['replications'][$k - 1] ?? '') ?>"
                                       placeholder="<?= $k ?>">
                            </div>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col d-flex justify-content-start">
                        <button type="submit" class="btn btn-primary my-3">Сохранить план эксперимента</button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </form>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Показываем модальное окно
            var myModal = new bootstrap.Modal(document.getElementById('exampleModal'), {});
            myModal.show();

            // Закрываем модальное окно через 3 секунды (опционально)
            setTimeout(function () {
                myModal.hide();
            }, 3000);
        });
    </script>
<?php else: ?>
    <div class="container">
        <div class="row">
            <h5>
                План эксперимента <span class="text-primary">"<?=$experiment['experiment_name']?>"</span><br>
            </h5>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col">
                <table class="table">
                    <thead>
                    <tr>
                        <th scope="col" >ID участка</th>
                        <th scope="col">Эксперимент</th>
                        <th scope="col">Фактор</th>
                        <th scope="col">Вариант</th>
                        <th scope="col">Повторность</th>
                    </tr>
                    </thead>
                    <?php foreach ($plots as $plot):?>
                        <tr>
                            <td>
                                <?=$plot['plot_id']?>
                            </td>
                            <td>
                                <?=$experiment_id?>
                            </td>
                            <td>
                                <?=$plot['name']?>
                            </td>
                            <td>
                                <?=$plot['variant']?>
                            </td>
                            <td>
                                <?=$plot['replication']?>
                            </td>
                        </tr>
                    <?php endforeach;?>
                </table>
            </div>
        </div>
        <div class="row my-3">
            <div class="col-3">
                <a href="" class="btn btn-info">Перечень показателей эксперимента</a>
            </div>
            <div class="col-9 d-flex justify-content-end">
                <a class="btn btn-success me-3 px-5" href="#">Редактировать план эксперимента</a>
                <a href="#" class="btn btn-danger px-5">Удалить план эксперимента</a>
            </div>
        </div>
    </div>
<?php endif ?>
<?php
include '../footer.php';
?>



