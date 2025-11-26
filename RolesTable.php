<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';

class RolesTable
{
    public static function get_all_roles(): array
    {
        $query = 'SELECT * FROM roles';

        try {
            $stmt = DataBase::get_connection()->prepare($query);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
        }
        $roles = $stmt->fetchAll();
        return $roles;
    }

    public static function create_role($role)
    {
        $sql = "INSERT INTO `roles` (role_name, description)
                VALUES (:role_name, :description)";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':role_name', $role['role_name'], PDO::PARAM_STR);
            $stmt->bindValue(':description', $role['description'], PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            echo $e;
            die;
        }
    }

    public static function edit_role($role)
    {
        $sql = "UPDATE roles SET role_name = :role_name, description = :description 
                 WHERE role_id = :role_id";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':role_name', $role['role_name'], PDO::PARAM_STR);
            $stmt->bindValue(':description', $role['description'], PDO::PARAM_STR);
            $stmt->bindValue(':role_id', intval($role['role_id']), PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
//            echo '<br>';
//            echo $e;
            die;
        }
    }

    public static function get_role_by_id(int $role_id): array
    {
        $query = 'SELECT * FROM roles WHERE role_id = :role_id LIMIT 1';
        try {
            $stmt = DataBase::get_connection()->prepare($query);
            $stmt -> bindParam(':role_id', $role_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
        $role = $stmt->fetch();
        if (!empty($role)) {
            return $role;
        } else {
            return [];
        }
    }

    public static function delete_role($role_id)
    {
        $sql = "DELETE FROM roles WHERE role_id = :role_id";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':role_id', $role_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }

}