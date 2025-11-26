<?php

class PositionActions
{
    public static function create_position():array
    {
        if ('POST' === $_SERVER['REQUEST_METHOD']) {
            $new_position_fields = [
                'position_name' => $_POST['name'],
                'description' => $_POST['description'],
            ];
            $errors = Logic::get_add_errors('positions', $new_position_fields);
            if (!$errors) {
                PositionsTable::create_position($new_position_fields);
                header('Location: ../position_processing.php?add_success=y');
            } else {
                return $errors;
            }
        }
        if ('POST' != $_SERVER['REQUEST_METHOD']) {
            return [];
        }
        if ('add_position.php' != $_POST['action']) {
            return [];
        }
        return [];
    }

    public static function edit_position():array
    {
        $edited_position_fields = [
            'position_name' => $_POST['position_name'],
            'description' => $_POST['description'],
        ];
        $errors = Logic::get_edit_errors('positions', $edited_position_fields);
        $edited_position_fields['position_id'] = $_POST['position_id'];
        if (!$errors) {
            PositionsTable::edit_position($edited_position_fields);
            header('Location: ../position_processing.php?edit_success=y');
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

    public static function delete_position():string
    {
        if (!empty($_POST['position_id'])) {
            $delete_position_data = intval($_POST['position_id']);
            $errors = Logic::get_delete_position_errors($delete_position_data);
            if (!$errors) {
                PositionsTable::delete_position($delete_position_data);
                header('Location: ../position_processing.php?delete_success=y');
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