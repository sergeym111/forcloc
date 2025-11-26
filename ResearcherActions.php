<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';
class ResearcherActions
{
    public static function add_researcher(): array
    {
        if ('POST' === $_SERVER['REQUEST_METHOD']) {
            $new_researcher_fields = [
                'researcher_name' => $_POST['name'],
                'email' => $_POST['email'],
                'position_id' => $_POST['position'],
                'role_id' => $_POST['role'],
                'department_id' => $_POST['department'],
                'password' => $_POST['password']
            ];
            $errors = Logic::get_add_errors('researchers', $new_researcher_fields);
            if (!$errors) {
                ResearchersTable::create_researcher($new_researcher_fields);
                header('Location: ../user_processing.php?add_success=y');
            } else {
                return $errors;
            }
        }
        if ('POST' != $_SERVER['REQUEST_METHOD']) {
            return [];
        }
        if ('add_user.php' != $_POST['action']) {
            return [];
        }
        return [];
    }
    public static function edit_researcher():array
    {
        $edited_researcher_fields = [
            'researcher_id' => $_POST['researcher_id'],
            'researcher_name' => $_POST['name'],
            'email' => $_POST['email'],
            'position_id' => $_POST['position'],
            'role_id' => $_POST['role'],
            'department_id' => $_POST['department'],
            'password' => $_POST['password']
        ];
        $errors = Logic::get_edit_errors('researchers', $edited_researcher_fields);
        if (!$errors) {
            ResearchersTable::edit_researcher($edited_researcher_fields);
            header('Location: ../user_processing.php?edit_success=y');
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
    public static function delete_researcher():string
    {
        if (!empty($_POST['researcher_id'])) {
            $delete_researcher_data = intval($_POST['researcher_id']);
            $errors = Logic::get_delete_researcher_errors($delete_researcher_data);
            if (!$errors) {
                ResearchersTable::delete_researcher($delete_researcher_data);
                header('Location: ../user_processing.php?delete_success=y&redirect=../user_processing.php');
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