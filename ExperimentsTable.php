<?php

class ExperimentsTable
{
    public static function get_all_experiments(): array
    {
        $query = 'SELECT * FROM experiments';
        try {
            $stmt = DataBase::get_connection()->prepare($query);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
        }
        $experiments = $stmt->fetchAll();
        return $experiments;
    }

    public static function get_experiment_by_id(int $experiment_id): array
    {
        $query = 'SELECT * FROM experiments WHERE experiment_id = :experiment_id LIMIT 1';
        try {
            $stmt = DataBase::get_connection()->prepare($query);
            $stmt -> bindParam(':experiment_id', $experiment_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
        $experiment = $stmt->fetch();
        if (!empty($experiment)) {
            return $experiment;
        } else {
            return [];
        }
    }

    public static function create_experiment($experiment)
    {
        $sql = "INSERT INTO `experiments` (experiment_name, description, start_date, end_date)
                VALUES (:experiment_name, :description, :start_date, :end_date)";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':experiment_name', $experiment['experiment_name'], PDO::PARAM_STR);
            $stmt->bindValue(':description', $experiment['description'], PDO::PARAM_STR);
            $stmt->bindValue(':start_date', $experiment['start_date'], PDO::PARAM_STR);
            $stmt->bindValue(':end_date', $experiment['end_date'], PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }

    public static function edit_experiment($experiment)
    {
        $sql = "UPDATE experiments SET experiment_name = :experiment_name, description = :description,
                       start_date = :start_date, end_date = :end_date
                 WHERE experiment_id = :experiment_id";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':experiment_name', $experiment['experiment_name'], PDO::PARAM_STR);
            $stmt->bindValue(':description', $experiment['description'], PDO::PARAM_STR);
            $stmt->bindValue(':start_date', $experiment['start_date'], PDO::PARAM_STR);
            $stmt->bindValue(':end_date', $experiment['end_date'], PDO::PARAM_STR);
            $stmt->bindValue(':experiment_id', intval($experiment['experiment_id']), PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }
    public static function delete_experiment($experiment_id)
    {
        $sql = "DELETE FROM experiments WHERE experiment_id = :experiment_id";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':experiment_id', $experiment_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }
    public static function create_experiment_plan($experiment_id, $plan_data)
    {
        $experiment_id = intval($experiment_id);
        $factor_names = $plan_data['factor_names'];
        $factor_descriptions = $plan_data['factor_descriptions'];
        $variant_names = $plan_data['variant_names'];
        $variant_descriptions = $plan_data['variant_descriptions'];
        $replications = $plan_data['replications'];
        echo '<pre>';
        print_r($factor_names);
        print_r($factor_descriptions);
        print_r($variant_names);
        print_r($variant_descriptions);
        print_r($replications);
        echo $experiment_id;
        echo '</pre>';
        $sql_factor = "INSERT INTO factors (experiment_id, name, description) 
            VALUES (:experiment_id, :name, :description)";
        try {
            $stmt = DataBase::get_connection()->prepare($sql_factor);
            foreach ($factor_names as $index => $factor_name) {
                $factor_description = $factor_descriptions[$index] ?? ''; // Если описание отсутствует, используем пустую строку

                // Привязка параметров
                $stmt->bindParam(':experiment_id', $experiment_id, PDO::PARAM_INT);
                $stmt->bindParam(':name', $factor_name, PDO::PARAM_STR);
                $stmt->bindParam(':description', $factor_description, PDO::PARAM_STR);

                // Выполнение запроса
                $stmt->execute();
            }
        } catch (PDOException $e){
            echo "An error occurred. Please try again later.  $e";
            die;
        }
        $sql_variant = "INSERT INTO factor_variants (experiment_id, variant_name, description) 
            VALUES (:experiment_id, :variant_name, :description)";
        try {
            $stmt = DataBase::get_connection()->prepare($sql_variant);
            foreach ($variant_names as $index => $variant_name) {
                $variant_description = $variant_descriptions[$index] ?? ''; // Если описание отсутствует, используем пустую строку

                // Привязка параметров
                $stmt->bindParam(':experiment_id', $experiment_id, PDO::PARAM_INT);
                $stmt->bindParam(':variant_name', $variant_name, PDO::PARAM_STR);
                $stmt->bindParam(':description', $variant_description, PDO::PARAM_STR);

                // Выполнение запроса
                $stmt->execute();
            }
        } catch (PDOException $e){
            echo "An error occurred. Please try again later.  $e";
            die;
        }
        $sql_replication = "INSERT INTO replications (experiment_id, replication_number, description) 
            VALUES (:experiment_id, :replication_number, :description)";
        try {
            $stmt = DataBase::get_connection()->prepare($sql_replication);
            foreach ($replications as $index => $replication_number) {
                $replication_description = $replication_descriptions[$index] ?? ''; // Если описание отсутствует, используем пустую строку

                // Привязка параметров
                $stmt->bindParam(':experiment_id', $experiment_id, PDO::PARAM_INT);
                $stmt->bindParam(':replication_number', $replication_number, PDO::PARAM_INT);
                $stmt->bindParam(':description', $replication_description, PDO::PARAM_STR);

                // Выполнение запроса
                $stmt->execute();
            }
        } catch (PDOException $e){
            echo "An error occurred. Please try again later. $e";
            die;
        }
    }
}