<?php
// Подключение автозагрузчика Composer
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
require '../../vendor/autoload.php'; // Подключение PhpSpreadsheet

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

include '../header.php';
include '../messageProcessing.php';

// Заглушки для фильтров


// Получаем данные для фильтров
$experiments = ExperimentsTable::get_all_experiments();
$parameters = ParametersTable::get_all_parameters();
$researchers = ResearchersTable::get_all_researchers();

// Получаем все измерения
$measurements = MeasurementsTable::get_all_measurements(); // Или используйте фильтрацию, если необходимо

// Обработка экспорта
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['export_long'])) {
        // Экспорт в длинный формат
        exportToExcel($measurements, 'long');
    } elseif (isset($_POST['export_wide'])) {
        // Преобразование в широкий формат и экспорт
        $wideData = transformToWideFormat($measurements);
        exportToExcel($wideData, 'wide');
    } elseif (isset($_POST['export_ml'])) {
        // Преобразование для ML и экспорт
        $mlData = transformToMLFormat($measurements);
        exportToExcel($mlData, 'ml');
    }
}

// Функция для преобразования в широкий формат
function transformToWideFormat($measurements) {
    $wideData = [];
    $parameters = []; // Список всех уникальных параметров

    // Сначала соберём все уникальные параметры
    foreach ($measurements as $row) {
        $parameters[$row['parameter_name']] = true;
    }

    // Преобразуем в широкий формат
    foreach ($measurements as $row) {
        $plotId = $row['plot_id'];
        if (!isset($wideData[$plotId])) {
            $wideData[$plotId] = [
                'plot_id' => $plotId,
                'experiment_id' => $row['experiment_id'],
                'measurement_date' => $row['measurement_date'],
            ];
            // Добавляем столбцы для всех параметров
            foreach ($parameters as $param => $value) {
                $wideData[$plotId][$param] = null;
            }
        }
        // Заполняем значения параметров
        $wideData[$plotId][$row['parameter_name']] = $row['value'];
    }

    return array_values($wideData);
}

// Функция для преобразования для ML
function transformToMLFormat($measurements) {
    $mlData = [];
    foreach ($measurements as $row) {
        $mlData[] = [
            'plot_id' => $row['plot_id'],
            'experiment_id' => $row['experiment_id'],
            'parameter_name' => $row['parameter_name'],
            'value' => $row['value'],
            'measurement_date' => $row['measurement_date'],
            'latitude' => $row['latitude'],
            'longitude' => $row['longitude'],
        ];
    }
    return $mlData;
}

// Функция для экспорта в Excel
function exportToExcel($data, $format) {
    // Очищаем буфер вывода
    ob_end_clean();

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Динамически определяем заголовки
    $headers = [];
    if (!empty($data)) {
        $headers = array_keys($data[0]);
    }

    // Записываем заголовки
    $col = 'A';
    foreach ($headers as $header) {
        $sheet->setCellValue($col . '1', $header);
        $col++;
    }

    // Записываем данные
    $row = 2;
    foreach ($data as $item) {
        $col = 'A';
        foreach ($item as $value) {
            $sheet->setCellValue($col . $row, $value);
            $col++;
        }
        $row++;
    }

    // Сохранение файла
    $filename = 'export_' . $format . '_format.xlsx';
    $writer = new Xlsx($spreadsheet);

    // Отправляем файл в браузер
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $writer->save('php://output');

    // Завершаем выполнение скрипта
    exit;
}
?>

    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <title>Анализ данных измерений</title>
    </head>
    <body>
    <div class="container">
        <div class="row my-3">
            <div class="col fs-4">
                Анализ данных измерений
            </div>
            <div class="col d-flex justify-content-end">
                <a class="btn btn-success mb-3 px-5" href="../mainPage.php">Назад</a>
            </div>
            <hr class="border-4 border-primary">
        </div>

        <!-- Кнопки экспорта -->
        <form method="POST" action="analyses.php">
            <div class="row mt-3">
                <div class="col">
                    <button type="submit" name="export_long" class="btn btn-primary px-5">Экспорт (Длинный формат)</button>
                    <button type="submit" name="export_wide" class="btn btn-secondary px-5">Экспорт (Широкий формат)</button>
                    <button type="submit" name="export_ml" class="btn btn-info px-5">Экспорт (Для ML)</button>
                </div>
            </div>
        </form>

        <!-- Фильтр -->
        <form method="GET" action="analyses.php">
            <div class="row g-3 mt-2">
                <div class="col-md-3">
                    <label class="form-label">ID эксперимента</label>
                    <input type="number" class="form-control" name="experiment_id" value="<?= htmlspecialchars($_GET['experiment_id'] ?? '') ?>">
                </div>
                <div class="col-8-md-3">
                    <label class="form-label">Название эксперимента</label>
                    <input type="text" class="form-control" name="experiment_name" value="<?= htmlspecialchars($_GET['experiment_name'] ?? '') ?>">
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Участок</label>
                    <select class="form-select" name="plot_id">
                        <option value="">Все</option>
                        <?php foreach ($plots as $plot): ?>
                            <option value="<?= $plot['plot_id'] ?>" <?= isset($_GET['plot_id']) && $_GET['plot_id'] == $plot['plot_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($plot['description']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Параметр</label>
                    <select class="form-select" name="parameter_id">
                        <option value="">Все</option>
                        <?php foreach ($parameters as $param): ?>
                            <option value="<?= $param['parameter_id'] ?>" <?= isset($_GET['parameter_id']) && $_GET['parameter_id'] == $param['parameter_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($param['name']) ?> (<?= htmlspecialchars($param['unit']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Код образца</label>
                    <input type="text" class="form-control" name="sample_code" value="<?= htmlspecialchars($_GET['sample_code'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Исследователь</label>
                    <select class="form-select" name="researcher_id">
                        <option value="">Все</option>
                        <?php foreach ($researchers as $researcher): ?>
                            <option value="<?= $researcher['researcher_id'] ?>" <?= isset($_GET['researcher_id']) && $_GET['researcher_id'] == $researcher['researcher_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($researcher['researcher_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row g-3 mt-2">
                <div class="col-md-3">
                    <label class="form-label">Значение (от)</label>
                    <input type="number" class="form-control" name="value_min" step="any" value="<?= htmlspecialchars($_GET['value_min'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Значение (до)</label>
                    <input type="number" class="form-control" name="value_max" step="any" value="<?= htmlspecialchars($_GET['value_max'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Дата (от)</label>
                    <input type="date" class="form-control" name="date_from" value="<?= htmlspecialchars($_GET['date_from'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Дата (до)</label>
                    <input type="date" class="form-control" name="date_to" value="<?= htmlspecialchars($_GET['date_to'] ?? '') ?>">
                </div>
            </div>

            <div class="row mt-3">
                <div class="col text-center">
                    <button type="submit" class="btn btn-primary px-5">Фильтровать</button>
                </div>
            </div>
        </form>

        <!-- Таблица с результатами -->
        <table class="table mt-4">
            <thead>
            <tr>
                <th>ID</th>
                <th>ID эксперимента</th>
                <th>Название эксперимента</th>
                <th>Номер участка</th>
                <th>Код образца</th>
                <th>Параметр</th>
                <th>Значение</th>
                <th>Ед. изм.</th>
                <th>Дата</th>
                <th>Широта</th>
                <th>Долгота</th>
                <th>Исследователь</th>
                <th>Создано</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($measurements as $row): ?>
                <tr>
                    <td><?= $row['measurement_id'] ?></td>
                    <td><?= $row['experiment_id'] ?></td>
                    <td><?= htmlspecialchars($row['experiment_name']) ?></td>
                    <td><?= $row['plot_id'] ?></td>
                    <td><?= htmlspecialchars($row['sample_code']) ?></td>
                    <td><?= htmlspecialchars($row['parameter_name']) ?></td>
                    <td><?= htmlspecialchars($row['value']) ?></td>
                    <td><?= htmlspecialchars($row['parameter_unit']) ?></td>
                    <td><?= $row['measurement_date'] ?></td>
                    <td><?= $row['latitude'] ?></td>
                    <td><?= $row['longitude'] ?></td>
                    <td><?= htmlspecialchars($row['researcher_name']) ?></td>
                    <td><?= $row['created_at'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    </body>
    </html>

<?php include '../footer.php'; ?>