<?php
function generateBreadcrumbs() {
    // Получить текущий URL
    $currentUrl = $_SERVER['REQUEST_URI'];

    // Разбить URL на части
    $urlParts = explode('/', trim($currentUrl, '/'));

    // Базовый URL
    $baseUrl = '/';

    // Массив для хлебных крошек
    $breadcrumbs = [
        ['name' => 'Главная', 'url' => $baseUrl] // Главная страница
    ];

    // Построение пути
    $path = '';
    foreach ($urlParts as $part) {
        $path .= $part . '/';
        $breadcrumbs[] = [
            'name' => ucfirst(urldecode($part)), // Название
            'url' => $baseUrl . $path
        ];
    }

    return $breadcrumbs;
}

function renderBreadcrumbs($breadcrumbs) {
    if (empty($breadcrumbs)) {
        return '';
    }

    $html = '<nav aria-label="breadcrumb" class="my-3">';
    $html .= '<ol class="breadcrumb">';

    foreach ($breadcrumbs as $index => $crumb) {
        if ($index === array_key_last($breadcrumbs)) {
            // Последний элемент (активный)
            $html .= '<li class="breadcrumb-item active" aria-current="page">' . htmlspecialchars($crumb['name']) . '</li>';
        } else {
            // Ссылки на предыдущие элементы
            $html .= '<li class="breadcrumb-item"><a href="' . htmlspecialchars($crumb['url']) . '">' . htmlspecialchars($crumb['name']) . '</a></li>';
        }
    }

    $html .= '</ol>';
    $html .= '</nav>';

    return $html;
}

// Генерация и вывод
$breadcrumbs = generateBreadcrumbs();
echo renderBreadcrumbs($breadcrumbs);
?>
