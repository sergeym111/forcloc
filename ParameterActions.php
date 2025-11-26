<?php

class ParameterActions
{
    public static function create_number_parameter(): array
    {
        if ('POST' == $_SERVER['REQUEST_METHOD']) {
            $data = [
                'name' => $_POST['name'],
                'unit' => $_POST['unit'],
                'description' => $_POST['description'],
            ];
            $errors = Logic::get_parameters_errors($data);
            $data['is_categorical'] = $_POST['is_categorical'];
            if (empty($errors)){
                ParametersTable::create_parameter($data);
                header('Location: ../experiment_measurements.php?add_success=y');
            }
            return $errors;
        };
        return [];
    }
    public static function create_categorical_parameter(): array
    {
        if ('POST' == $_SERVER['REQUEST_METHOD']) {
            $data = [
                'name' => $_POST['name'],
                'description' => $_POST['description'],
            ];
            $errors = Logic::get_categorical_parameters_errors($data);
            $data['is_categorical'] = $_POST['is_categorical'];
            if (empty($errors)){
                $parameter_id = ParametersTable::create_categorical_parameter($data);
                $returned_data = [
                    'parameter_id' => $parameter_id ?? '',
                    'parameter_name' => $_POST['name'] ?? '',
                ];
                return $returned_data;
            }
            $returned_data = [
                'errors' => $errors,
            ];
            return $returned_data;
        };
        return [];
    }
    public static function edit_number_parameter($parameter_id): array
    {
        if ('POST' == $_SERVER['REQUEST_METHOD']) {
            $data = [
                'name' => $_POST['name'],
                'unit' => $_POST['unit'],
                'description' => $_POST['description'],
            ];
            $errors = Logic::get_parameters_errors($data);
            $data['is_categorical'] = $_POST['is_categorical'];
            if (empty($errors)){
                ParametersTable::edit_parameter($parameter_id, $data);
                header('Location: ../experiment_measurements.php?edit_success=y');
            }
            return $errors;
        };
        return [];
    }
    public static function delete_number_parameter()
    {
        if (!empty($_POST['parameter_id'])) {
            $data = $_POST['parameter_id'];
            $errors = Logic::get_delete_number_parameter_error($data);
            if (!$errors) {
                ParametersTable::delete_number_parameter($data);
                header('Location: ../experiment_measurements.php?delete_success=y');
            } else {
                return $errors;
            }
        }
        if ('POST' != $_SERVER['REQUEST_METHOD']) {
            return '';
        }
        return '';
    }
}