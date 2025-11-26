<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';

class Logic
{
    public static function get_add_errors($table_name, $fields): array
    {
        $errors = [];
        $table_rules = [
            'researchers' => [
                'researcher_name' => ['required' => true],
                'email' => ['required' => true, 'email' => true, 'not_in_BD' => true],
                'position_id' => ['required' => true],
                'role_id' => ['required' => true],
                'department_id' => ['required' => true],
                'password' => ['required' => true],
            ],
            'positions' => [
                'position_name' => ['required' => true],
                'description' => ['required' => true],
            ],
            'roles' => [
                'role_name' => ['required' => true],
                'description' => ['required' => true],
            ],
            'departments' => [
                'department_name' => ['required' => true],
                'description' => ['required' => true],
            ],
            'experiment_parameters' => [
                'number_of_factors' => ['required' => true, 'min_value' => 1, 'integer' => true],
                'number_of_variants' => ['required' => true, 'min_value' => 1, 'integer' => true],
                'number_of_replications' => ['required' => true, 'min_value' => 1, 'integer' => true],
            ],
            'experiments' => [
                'experiment_name' => ['required' => true],
                'description' => ['required' => true],
                'start_date' => ['required' => true],
                'end_date' => ['required' => true]
            ],
        ];
        if (!isset($table_rules[$table_name])) {
            return ['general' => 'Validation rules for the table are not defined.'];
        }

        $rules = $table_rules[$table_name];
        foreach ($fields as $field => $value) {
            $method = 'get_add_' . $field . '_validation_errors';  // Составляем имя метода
            $error = '';
            if (method_exists(__CLASS__, $method)) {
                $error = call_user_func([__CLASS__, $method], $value, $rules[$field]);
            }
            if ($error) {
                $errors[$field] = $error;
            }
        }
        return $errors;
    }

    public static function get_edit_errors($table_name, $researcher_fields): array
    {
        $errors = [];
        $table_rules = [
            'researchers' => [
                'researcher_name' => ['required' => true],
                'email' => ['required' => true, 'email' => true, 'new_not_in_BD' => true],
                'position_id' => ['required' => true],
                'role_id' => ['required' => true],
                'department_id' => ['required' => true],
                'password' => ['required' => true],
            ],
            'positions' => [
                'position_name' => ['required' => true],
                'description' => ['required' => true],
            ],
            'roles' => [
                'role_name' => ['required' => true],
                'description' => ['required' => true],
            ],
            'departments' => [
                'department_name' => ['required' => true],
                'description' => ['required' => true],
            ],
            'experiments' => [
                'experiment_name' => ['required' => true],
                'description' => ['required' => true],
                'start_date' => ['required' => true],
                'end_date' => ['required' => true]
            ],
            'experiment_parameters' => [
                'experiment_name' => ['required' => true],
                'description' => ['required' => true],
                'start_date' => ['required' => true],
                'end_date' => ['required' => true]
            ],
            // Добавляйте правила для других таблиц по мере необходимости
        ];

        if (!isset($table_rules[$table_name])) {
            return ['general' => 'Validation rules for the table are not defined.'];
        }

        $rules = $table_rules[$table_name];

        foreach ($researcher_fields as $field => $value) {
            $method = 'get_edit_' . $field . '_validation_errors';  // Составляем имя метода
            $error = '';
            if (method_exists(__CLASS__, $method)) {
                if ('email' == $field) {
                    $error = call_user_func([__CLASS__, $method], $value, $rules[$field], $researcher_fields['researcher_id']);
                } else {
                    $error = call_user_func([__CLASS__, $method], $value, $rules[$field]);
                }
            }
            if ($error) {
                $errors[$field] = $error;
            }
        }
        return $errors;
    }

//_________________________researcher__________________________________________________________
    public static function get_add_researcher_name_validation_errors($name, $rules): string
    {
        if (isset($rules['required']) && empty($name)) {
            return 'Введите ФИО';
        }
        return '';
    }

    public static function get_add_email_validation_errors($email, $rules): string
    {
        if ($rules['required'] && empty($email)) {
            return 'Email обязателен';
        }
        if (isset($rules['email']) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Пожалуйста, введите действительный email';
        }
        $researcher_email = ResearchersTable::get_researcher_by_email($email);
        if (isset($rules['not_in_BD']) && !empty($researcher_email)) {
            return 'Такой email занят';
        }
        return '';
    }

    public static function get_add_position_id_validation_errors($position, $rules): string
    {
        if ($rules['required'] && empty($position)) {
            return 'Выберите должность';
        }
        return '';
    }

    public static function get_add_role_id_validation_errors($role, $rules): string
    {
        if ($rules['required'] && empty($role)) {
            return 'Выберите роль пользователя в системе';
        }
        return '';
    }

    public static function get_add_department_id_validation_errors($department, $rules): string
    {
        if ($rules['required'] && empty($department)) {
            return 'Выберите отдел';
        }
        return '';
    }

    public static function get_add_password_validation_errors($password, $rules): string
    {
        if (isset($rules['required']) && empty($password)) {
            return 'Вы не задали пароль';
        }
        if (!preg_match('/^(?=.*[A-Z])(?=.*[0-9])(?=.*[\W_]).{6,}$/', $password)) {
            return 'Пароль должен быть не короче 6 знаков, содержать латинские символы, хотя бы одну заглавную букву, 
            одну цифру и один специальный символ';
        }
        return '';
    }

    public static function get_edit_researcher_name_validation_errors($name, $rules): string
    {
        if (isset($rules['required']) && empty($name)) {
            return 'Введите ФИО';
        }
        return '';
    }

    public static function get_edit_email_validation_errors($email, $rules, $researcher_id): string
    {
        if ($rules['required'] && empty($email)) {
            return 'Email обязателен';
        }
        if (isset($rules['email']) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Пожалуйста, введите действительный email';
        }
        $researcher = ResearchersTable::get_researcher_by_email($email);
        if (isset($rules['new_not_in_BD']) && !empty($researcher) && ($researcher_id != $researcher[0]['researcher_id'])) {
            return 'Такой email занят';
        }
        return '';
    }

    public static function get_edit_position_id_validation_errors($position, $rules): string
    {
        if ($rules['required'] && empty($position)) {
            return 'Выберите должность';
        }
        return '';
    }

    public static function get_edit_role_id_validation_errors($role, $rules): string
    {
        if ($rules['required'] && empty($role)) {
            return 'Выберите роль пользователя в системе';
        }
        return '';
    }

    public static function get_edit_department_id_validation_errors($department, $rules): string
    {
        if ($rules['required'] && empty($department)) {
            return 'Выберите отдел';
        }
        return '';
    }

    public static function get_edit_password_validation_errors($password, $rules): string
    {
        if (isset($rules['required']) && empty($password)) {
            $error = 'Вы не задали пароль';
            return $error;
        }
        if (!preg_match('/^(?=.*[A-Z])(?=.*[0-9])(?=.*[\W_]).{6,}$/', $password)) {
            return 'Пароль должен быть не короче 6 знаков, содержать только латинские символы, хотя бы одну заглавную букву, одну цифру и один специальный символ';
        }
        return '';
    }

    public static function get_delete_researcher_errors($researcher_id): string
    {
        $researcher = ResearchersTable::get_researcher_by_id($researcher_id);
        if (empty($researcher)) {
            return 'Этого пользователя нет в системе';
        }
        return '';
    }
//__________________________________________end_researcher_________________________________________________________
//__________________________________________position_______________________________________________________________
    public static function get_add_position_name_validation_errors($name, $rules): string
    {
        if (isset($rules['required']) && empty($name)) {
            return 'Введите наименование должности';
        }
        return '';
    }

    public static function get_add_description_validation_errors($name, $rules): string
    {
        if (isset($rules['required']) && empty($name)) {
            return 'Введите описание';
        }
        return '';
    }

    public static function get_edit_position_name_validation_errors($name, $rules): string
    {
        if (isset($rules['required']) && empty($name)) {
            return 'Должность';
        }
        return '';
    }

    public static function get_edit_description_validation_errors($name, $rules): string
    {
        if (isset($rules['required']) && empty($name)) {
            return 'Описание';
        }
        return '';
    }

    public static function get_delete_position_errors($position_id): string
    {
        $position = PositionsTable::get_position_by_id($position_id);
        if (empty($position)) {
            return 'Этого пользователя нет в системе';
        }
        return '';
    }
//________________________________________end_position_____________________________________________________________
//________________________________________role_____________________________________________________________________
    public static function get_add_role_name_validation_errors($name, $rules): string
    {
        if (isset($rules['required']) && empty($name)) {
            return 'Введите наименование роли';
        }
        return '';
    }

    //метод обработки поля описание при добавлении полностью соответствует такому же в разделе position
    public static function get_edit_role_name_validation_errors($name, $rules): string
    {
        if (isset($rules['required']) && empty($name)) {
            return 'Роль';
        }
        return '';
    }

    ////метод обработки поля описание при редактировании полностью соответствует такому же в разделе position

    public static function get_delete_role_errors($role_id): string
    {
        $role = RolesTable::get_role_by_id($role_id);
        if (empty($role)) {
            return 'Такой роли нет в системе';
        }
        return '';
    }
//________________________________________end_role_________________________________________________________________
//________________________________________department_______________________________________________________________
    public static function get_add_department_name_validation_errors($name, $rules): string
    {
        if (isset($rules['required']) && empty($name)) {
            return 'Введите наименование отдела';
        }
        return '';
    }

    //метод обработки поля описание при добавлении полностью соответствует такому же в разделе position
    public static function get_edit_department_name_validation_errors($name, $rules): string
    {
        if (isset($rules['required']) && empty($name)) {
            return 'Название отдела';
        }
        return '';
    }

    ////метод обработки поля описание при редактировании полностью соответствует такому же в разделе position

    public static function get_delete_department_errors($department_id): string
    {
        $department = DepartmentsTable::get_department_by_id($department_id);
        if (empty($department)) {
            return 'Такого отдела нет в системе';
        }
        return '';
    }
//________________________________________end_department___________________________________________________________
//________________________________________start_experiment_parameters______________________________________________
    public static function get_add_number_of_factors_validation_errors($value, $rules): string
    {
        if ($rules['required'] && ($value === null || $value === '')) {
            return 'Введите количество факторов';
        }
        if (isset($rules['integer']) && (!is_numeric($value) || (int)$value != $value)) {
            return 'Количество факторов: значение должно быть целым числом';
        }
        if (isset($rules['min_value']) && $value < $rules['min_value']) {
            return 'Значение должно быть большим нуля';
        }
        return '';
    }

    public static function get_add_number_of_variants_validation_errors($value, $rules): string
    {
        if ($rules['required'] && ($value === null || $value === '')) {
            return 'Введите количество вариантов';
        }
        if (isset($rules['integer']) && (!is_numeric($value) || (int)$value != $value)) {
            return 'Количество вариантов: значение должно быть целым числом';
        }
        if (isset($rules['min_value']) && $value < $rules['min_value']) {
            return 'Значение должно быть большим нуля';
        }
        return '';
    }

    public static function get_add_number_of_replications_validation_errors($value, $rules): string
    {
        if ($rules['required'] && ($value === null || $value === '')) {
            return 'Введите количество повторностей';
        }
        if (isset($rules['integer']) && (!is_numeric($value) || (int)$value != $value)) {
            return 'Количество повторностей: значение должно быть целым числом';
        }
        if (isset($rules['min_value']) && $value < $rules['min_value']) {
            return 'Значение должно быть большим нуля';
        }
        return '';
    }
    //метод обработки поля описание при добавлении полностью соответствует такому же в разделе position

    ////метод обработки поля описание при редактировании полностью соответствует такому же в разделе position

    public static function get_delete_experiment_errors($experiment_id): string
    {
        $experiment = ExperimentsTable::get_experiment_by_id($experiment_id);
        if (empty($experiment)) {
            return 'Такого эксперимента нет в системе';
        }
        return '';
    }
//________________________________________end_experiment_parameters________________________________________________
//________________________________________start_experiments________________________________________________________
    public static function get_add_experiment_name_validation_errors($value, $rules): string
    {
        if ($rules['required'] && empty($value)) {
            return 'Введите название эксперимента';
        }
        return '';
    }

    //поле дескрипшн уже проверяется ранее
    public static function get_add_start_date_validation_errors($value, $rules): string
    {
        if ($rules['required'] && empty($value)) {
            return 'Задайте начальную дату эксперимента';
        }
        return '';
    }

    public static function get_add_end_date_validation_errors($value, $rules): string
    {
        if ($rules['required'] && empty($value)) {
            return 'Задайте дату окончания эксперимента';
        }
        return '';
    }

    public static function get_edit_experiment_name_validation_errors($value, $rules): string
    {
        if ($rules['required'] && empty($value)) {
            return 'Введите название эксперимента';
        }
        return '';
    }

    //поле дескрипшн уже проверяется ранее
    public static function get_edit_start_date_validation_errors($value, $rules): string
    {
        if ($rules['required'] && empty($value)) {
            return 'Задайте начальную дату эксперимента';
        }
        return '';
    }

    public static function get_edit_end_date_validation_errors($value, $rules): string
    {
        if ($rules['required'] && empty($value)) {
            return 'Задайте дату окончания эксперимента';
        }
        return '';
    }
//________________________________________end_experiments__________________________________________________________
//________________________________________experiment_plan__________________________________________________________
    public static function get_experiment_plan_errors($plan_data): array
    {
        $subst_names = [
            'factor_names' => 'Фактор',
            'factor_descriptions' => 'Описание фактора',
            'variant_names' => 'Вариант',
            'variant_descriptions' => 'Описание варианта',
            'replications' => 'Повторность',
        ];
        $factor_names = $plan_data['factor_names'];
        $factor_descriptions = $plan_data['factor_descriptions'];
        $variant_names = $plan_data['variant_names'];
        $variant_descriptions = '';
        $errors = [];
        foreach ($plan_data as $plan_item_name => $plan_item_data) {
            foreach ($plan_item_data as $item_name => $item) {
                $plan_div = $plan_item_name;
                $plan_item_number = intval($item_name) + 1;
                if (empty($item)) {
                    $errors["$plan_div"][] = "$subst_names[$plan_div]" . " " . "$plan_item_number";
                }
            }
        }
//        echo '<pre>';
//        print_r($errors);
//        echo '</pre>';
//        echo 'errors';
        return $errors;
    }
//________________________________________end_experiment_plan______________________________________________________
//________________________________________start_parameters_________________________________________________________
    public static function get_parameters_errors($data)
    {
        $errors = [];
        $translations = [
            "name" => "Наименование параметра",
            "unit" => "Единица измерения",
            "description" => "Описание",
        ];

        foreach ($data as $parameter => $value) {
            if (empty($value)) {
                $parameter_rus = $translations[$parameter] ?? $parameter;
                $errors[] = "Заполните поле " . '"' . "$parameter_rus" . '"';
            }
        }
        return $errors;
    }
    public static function get_categorical_parameters_errors($data)
    {
        $errors = [];
        $translations = [
            "name" => "Наименование параметра",
            "description" => "Описание",
        ];
        foreach ($data as $parameter => $value) {
            if (empty($value)) {
                $parameter_rus = $translations[$parameter] ?? $parameter;
                $errors[] = "Заполните поле " . '"' . "$parameter_rus" . '"';
            }
        }

        return $errors;
    }
    public static function get_delete_number_parameter_error($parameter_id): string
    {
        $parameter = ParametersTable::get_parameter_by_id($parameter_id);
        if (empty($parameter)) {
            return 'Такого параметра нет в системе';
        }
        return '';
    }
//________________________________________end_parameters___________________________________________________________
    public static function  get_category_errors($data): array
    {
        $errors = [];
        if(empty($data['name'])){
            $errors['name']='Введите наименование категории';
        }
        if(empty($data['description'])){
            $errors['description']='Введите описание категории';
        }
        return $errors;
    }
}