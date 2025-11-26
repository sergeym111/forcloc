<?php

class RoleActions
{
    public static function create_role():array
    {
        if ('POST' === $_SERVER['REQUEST_METHOD']) {
            $new_role_fields = [
                'role_name' => $_POST['name'],
                'description' => $_POST['description'],
            ];
            $errors = Logic::get_add_errors('roles', $new_role_fields);
            if (!$errors) {
                RolesTable::create_role($new_role_fields);
                header('Location: ../role_processing.php?add_success=y');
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

    public static function edit_role():array
    {
        $edited_role_fields = [
            'role_name' => $_POST['role_name'],
            'description' => $_POST['description'],
        ];
        $errors = Logic::get_edit_errors('roles', $edited_role_fields);
        $edited_role_fields['role_id'] = $_POST['role_id'];
        if (!$errors) {
            RolesTable::edit_role($edited_role_fields);
            header('Location: ../role_processing.php?edit_success=y');
        } else {
            return $errors;
        }
        if ('POST' != $_SERVER['REQUEST_METHOD']) {
            return [];
        }
        if ('edit_user.php' != $_POST['action']) {
            return [];
        }
        return [];
    }

    public static function delete_role():string
    {
        if (!empty($_POST['role_id'])) {
            $delete_role_data = intval($_POST['role_id']);
            $errors = Logic::get_delete_role_errors($delete_role_data);
            if (!$errors) {
                RolesTable::delete_role($delete_role_data);
                header('Location: ../role_processing.php?delete_success=y');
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