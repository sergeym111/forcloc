<?php

class ParameterCategoriesActions
{
    public static function create_category($parameter_id)
    {

        if ('POST' == $_SERVER['REQUEST_METHOD']) {
            $data = [
                'name' => $_POST['name'],
                'description' => $_POST['description'],
            ];
            $errors = Logic::get_category_errors($data);
            $data['parameter_id'] = $_POST['parameter_id'];
            if (empty($errors)){
                ParameterCategoriesTable::create_category($data);
                header('Location: add_categories.php?add_success=y' . "&parameter_id=" . $_POST['parameter_id']);
            }
            return $errors;
        };
        return [];
    }

    public static function edit_category()
    {
        if ('POST' == $_SERVER['REQUEST_METHOD']) {
            $data = [
                'category_id' => $_POST['category_id'],
                'parameter_id' => $_POST['parameter_id'],
                'name' => $_POST['name'],
                'description' => $_POST['description'],
            ];
            $errors = Logic::get_category_errors($data);
            $data['parameter_id'] = $_POST['parameter_id'];
            if (empty($errors)){
                ParameterCategoriesTable::edit_category($data);
                header('Location: view_categorical_measurement.php?edit_success=y' . "&category_id=" . $_POST['category_id'] . "&parameter_id=" . $_POST['parameter_id'] );
            }
            return $errors;
        };
        return [];
    }
}