<?php

class DepartmentActions
{
    public static function create_department():array
    {
        if ('POST' === $_SERVER['REQUEST_METHOD']) {
            $new_department_fields = [
                'department_name' => $_POST['name'],
                'description' => $_POST['description'],
            ];
            $errors = Logic::get_add_errors('departments', $new_department_fields);
            if (!$errors) {
                DepartmentsTable::create_department($new_department_fields);
                header('Location: ../department_processing.php?add_success=y');
            } else {
                return $errors;
            }
        }
        if ('POST' != $_SERVER['REQUEST_METHOD']) {
            return [];
        }
        if ('add_department.php' != $_POST['action']) {
            return [];
        }
        return [];
    }

    public static function edit_department():array
    {
        $edited_department_fields = [
            'department_name' => $_POST['department_name'],
            'description' => $_POST['description'],
        ];
        $errors = Logic::get_edit_errors('departments', $edited_department_fields);
        $edited_department_fields['department_id'] = $_POST['department_id'];
        if (!$errors) {
            DepartmentsTable::edit_department($edited_department_fields);
            header('Location: ../department_processing.php?edit_success=y');
        } else {
            return $errors;
        }
        if ('POST' != $_SERVER['REQUEST_METHOD']) {
            return [];
        }
        if ('edit_department.php' != $_POST['action']) {
            return [];
        }
        return [];
    }

    public static function delete_department():string
    {
        if (!empty($_POST['department_id'])) {
            $delete_department_data = intval($_POST['department_id']);
            $errors = Logic::get_delete_department_errors($delete_department_data);
            if (!$errors) {
                DepartmentsTable::delete_department($delete_department_data);
                header('Location: ../department_processing.php?delete_success=y');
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