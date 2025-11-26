<?php

class ExperimentActions
{
    public static function get_experiment_description_errors(): array
    {
        if ('POST' === $_SERVER['REQUEST_METHOD']) {
            $experiment_description = [
                'experiment_name' => $_POST['experiment_name'],
                'description' => $_POST['description'],
                'start_date' => $_POST['start_date'],
                'end_date' => $_POST['end_date'],
            ];
        }
        $errors = Logic::get_add_errors('experiments', $experiment_description);
        if (!$errors) {
            ExperimentsTable::create_experiment($experiment_description);
            header('Location: experiment_planning_tools.php?add_success=y');
        } else {
            return $errors;
        }
        return [];
    }

    public static function get_plan_parameters_errors(): array
    {
        if ('GET' === $_SERVER['REQUEST_METHOD']) {
            $experiment_parameters = [
                'number_of_factors' => $_GET['number_of_factors'] ?? '',
                'number_of_variants' => $_GET['number_of_variants'] ?? '',
                'number_of_replications' => $_GET['number_of_replications'] ?? '',
            ];
        } elseif ('POST' === $_SERVER['REQUEST_METHOD']) {
            $experiment_parameters = [
                'number_of_factors' => $_POST['number_of_factors'] ?? '',
                'number_of_variants' => $_POST['number_of_variants'] ?? '',
                'number_of_replications' => $_POST['number_of_replications'] ?? '',
            ];
        }
        $errors = Logic::get_add_errors('experiment_parameters', $experiment_parameters);
        if ($errors) {
            return $errors;
        }
        return [];
    }

    public static function create_experiment(): array
    {
        if ('POST' === $_SERVER['REQUEST_METHOD']) {
            $new_experiment_fields = [
                'experiment_name' => $_POST['experiment_name'],
                'description' => $_POST['description'],
                'start_date' => $_POST['start_date'],
                'end_date' => $_POST['end_date'],
            ];
            $errors = Logic::get_add_errors('experiments', $new_experiment_fields);
            if (!$errors) {
                ExperimentsTable::create_experiment($new_experiment_fields);
                header('Location: ../experiment_parameters.php?add_success=y');
            } else {
                return $errors;
            }
        }
        if ('POST' != $_SERVER['REQUEST_METHOD']) {
            return [];
        }
        if ('add_experiment.php' != $_POST['action']) {
            return [];
        }
        return [];
    }

    public static function edit_experiment(): array
    {
        $edited_experiment_fields = [
            'experiment_name' => $_POST['experiment_name'],
            'description' => $_POST['description'],
            'start_date' => $_POST['start_date'],
            'end_date' => $_POST['end_date'],
        ];
        $errors = Logic::get_edit_errors('experiments', $edited_experiment_fields);
        $edited_experiment_fields['experiment_id'] = $_POST['experiment_id'];
        if (!$errors) {
            ExperimentsTable::edit_experiment($edited_experiment_fields);
            header('Location: ../experiment_planning_tools.php?edit_success=y');
        } else {
            return $errors;
        }
        if ('POST' != $_SERVER['REQUEST_METHOD']) {
            return [];
        }
        if ('edit_experiment.php' != $_POST['action']) {
            return [];
        }
        return [];
    }

    public static function delete_experiment(): string
    {
        if (!empty($_POST['experiment_id'])) {
            $delete_experiment_data = intval($_POST['experiment_id']);
            $errors = Logic::get_delete_experiment_errors($delete_experiment_data);
            if (!$errors) {
                ExperimentsTable::delete_experiment($delete_experiment_data);
                header('Location: ../experiment_planning_tools.php?delete_success=y');
            } else {
                return $errors;
            }
        }
        if ('POST' != $_SERVER['REQUEST_METHOD']) {
            return '';
        }
        return '';
    }

    public static function create_experiment_plan(): array
    {
        if ('POST' == $_SERVER['REQUEST_METHOD']) {
            if (
                empty($_POST['factor_names']) &&
                empty($_POST['factor_descriptions']) &&
                empty($_POST['variant_names']) &&
                empty($_POST['variant_descriptions']) &&
                empty($_POST['replications'])
            ) {
                return [];
            } else {
                $experiment_id = $_POST['experiment_id'];
                $plan_data = [
                    'factor_names' => $_POST['factor_names'] ?? [],
                    'factor_descriptions' => $_POST['factor_descriptions'] ?? [],
                    'variant_names' => $_POST['variant_names'] ?? [],
                    'variant_descriptions' => $_POST['variant_descriptions'],
                    'replications' => $_POST['replications'] ?? [],
                ];
            }

//            echo '<pre>';
//            print_r($plan_data);
//            echo '</pre>';
//        echo 'create_experiment_plan';
//        die;
            $errors = Logic::get_experiment_plan_errors($plan_data);
//            echo '<pre>';
//            print_r($errors);
//            echo '</pre>';
            if (!$errors) {
                echo 'id = ' . $experiment_id;
                ExperimentsTable::create_experiment_plan($experiment_id, $plan_data);
                PlotsTable::create_plots($experiment_id);
                header('Location: experiment_planning_tools.php?add_success=y');
            } else {
                return $errors;
            }
        }
        return [];
    }
}