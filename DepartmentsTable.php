<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App//.core/index.php';

class DepartmentsTable
{
    public static function get_all_departments(): array
    {
        $query = 'SELECT * FROM departments';
        try {
            $stmt = DataBase::get_connection()->prepare($query);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
        }
        if ($stmt) {
            return $stmt->fetchAll();
        } else {
            echo "An error occurred. Please try again later.";
        }
        return [];
    }

    public static function get_department_by_id(int $department_id): array
    {
        $query = 'SELECT * FROM departments WHERE department_id = :department_id LIMIT 1';
        try {
            $stmt = DataBase::get_connection()->prepare($query);
            $stmt -> bindParam(':department_id', $department_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
        $department = $stmt->fetch();
        if (!empty($department)) {
            return $department;
        } else {
            return [];
        }
    }
    public static function create_department($department)
    {
        $sql = "INSERT INTO `departments` (department_name, description)
                VALUES (:department_name, :description)";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':department_name', $department['department_name'], PDO::PARAM_STR);
            $stmt->bindValue(':description', $department['description'], PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }
    public static function edit_department($department)
    {
        $sql = "UPDATE departments SET department_name = :department_name, description = :description 
                 WHERE department_id = :department_id";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':department_name', $department['department_name'], PDO::PARAM_STR);
            $stmt->bindValue(':description', $department['description'], PDO::PARAM_STR);
            $stmt->bindValue(':department_id', intval($department['department_id']), PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }
    public static function delete_department($department_id)
    {
        $sql = "DELETE FROM departments WHERE department_id = :department_id";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':department_id', $department_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }
}