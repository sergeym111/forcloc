<?php

class ParameterCategoriesTable
{
    public static function get_category_by_id($category_id)
    {
        $query = "SELECT * FROM parameter_categories WHERE category_id = :category_id LIMIT 1";
        try {
            $stmt = DataBase::get_connection()->prepare($query);
            $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
        if ($stmt) {
            return $stmt->fetch();
        }
        else {
            return [];
        }
    }
    public static function get_categories_by_parameter_id($parameter_id): array
    {
        $query = '
                    SELECT 
                        pc.category_id,
                        p.name AS parameter_name,
                        pc.name AS category_name,
                        pc.description
                    FROM 
                        parameter_categories pc 
                    LEFT JOIN 
                        parameters p ON pc.parameter_id = p.parameter_id
                    WHERE 
                        pc.parameter_id = :parameter_id
                    ';
        try {
            $stmt = DataBase::get_connection()->prepare($query);
            $stmt->bindParam(':parameter_id', $parameter_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
        if ($stmt) {
            return $stmt->fetchAll();
        }
        else {
            return [];
        }
    }

    public static function create_category($data)
    {
        $sql = "INSERT INTO `parameter_categories` (parameter_id, name, description)
                VALUES (:parameter_id, :name, :description)";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':parameter_id', $data['parameter_id'], PDO::PARAM_INT);
            $stmt->bindValue(':name', $data['name'], PDO::PARAM_STR);
            $stmt->bindValue(':description', $data['description'], PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later." . $e;
            die;
        }

    }

    public static function edit_category($data)
    {
        $sql = "UPDATE `parameter_categories` SET parameter_id = :parameter_id, name = :name, description = :description 
                 WHERE category_id = :category_id";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':category_id', $data['category_id'], PDO::PARAM_INT);
            $stmt->bindValue(':parameter_id', $data['parameter_id'], PDO::PARAM_INT);
            $stmt->bindValue(':name', $data['name'], PDO::PARAM_STR);
            $stmt->bindValue(':description', $data['description'], PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later." . $e;
            die;
        }

    }
}