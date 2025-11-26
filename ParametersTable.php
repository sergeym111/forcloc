<?php

class ParametersTable
{
    public static function get_all_parameters(): array
    {
        $sql = 'SELECT * FROM parameters';
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
        }
        $parameters = $stmt->fetchAll();
        return $parameters;
    }

    public static function create_parameter($data)
    {
        $sql = "INSERT INTO `parameters` (name, unit, is_categorical, description)
                VALUES (:name, :unit, :is_categorical, :description)";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':name', $data['name'], PDO::PARAM_STR);
            $stmt->bindValue(':unit', $data['unit'], PDO::PARAM_STR);
            $stmt->bindValue(':is_categorical', $data['is_categorical'], PDO::PARAM_INT);
            $stmt->bindValue(':description', $data['description'], PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }

    public static function create_categorical_parameter($data)
    {
        $sql = "INSERT INTO `parameters` (name, is_categorical, description)
                VALUES (:name, :is_categorical, :description)";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':name', $data['name'], PDO::PARAM_STR);
            $stmt->bindValue(':is_categorical', $data['is_categorical'], PDO::PARAM_INT);
            $stmt->bindValue(':description', $data['description'], PDO::PARAM_STR);
            $stmt->execute();
            return DataBase::lastInsertId();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }

    }
    public static function edit_parameter($parameter_id, $data)
    {
        $sql = "UPDATE parameters SET name = :name, unit = :unit, is_categorical = :is_categorical, description = :description 
                 WHERE parameter_id = :parameter_id";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':parameter_id', $parameter_id, PDO::PARAM_STR);
            $stmt->bindValue(':name', $data['name'], PDO::PARAM_STR);
            $stmt->bindValue(':unit', $data['unit'], PDO::PARAM_STR);
            $stmt->bindValue(':is_categorical', $data['is_categorical'], PDO::PARAM_INT);
            $stmt->bindValue(':description', $data['description'], PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }

    public static function get_parameter_by_id($parameter_id)
    {
        $query = 'SELECT * FROM parameters WHERE parameter_id = :parameter_id LIMIT 1';
        try {
            $stmt = DataBase::get_connection()->prepare($query);
            $stmt->bindParam(':parameter_id', $parameter_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
        $parameter = $stmt->fetch();
        if (!empty($parameter)) {
            return $parameter;
        } else {
            return [];
        }
    }
    public static function delete_number_parameter($parameter_id)
    {
        $sql = "DELETE FROM parameters WHERE parameter_id = :parameter_id";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':parameter_id', $parameter_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }
}