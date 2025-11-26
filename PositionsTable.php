<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/FieldExperiment/App/.core/index.php';

class PositionsTable
{
    public static function create_position($position)
    {
        $sql = "INSERT INTO `positions` (position_name, description)
                VALUES (:position_name, :description)";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':position_name', $position['position_name'], PDO::PARAM_STR);
            $stmt->bindValue(':description', $position['description'], PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }
    public static function edit_position($position)
    {
        $sql = "UPDATE positions SET position_name = :position_name, description = :description 
                 WHERE position_id = :position_id";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':position_name', $position['position_name'], PDO::PARAM_STR);
            $stmt->bindValue(':description', $position['description'], PDO::PARAM_STR);
            $stmt->bindValue(':position_id', intval($position['position_id']), PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }
    public static function get_all_positions(): array
    {
        $query = 'SELECT * FROM positions';
        try {
            $stmt = DataBase::get_connection()->prepare($query);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
        }
        $positions = $stmt->fetchAll();
        return $positions;
    }
    public static function get_position_by_id(int $position_id): array
    {
        $query = 'SELECT * FROM positions WHERE position_id = :position_id LIMIT 1';
        try {
            $stmt = DataBase::get_connection()->prepare($query);
            $stmt -> bindParam(':position_id', $position_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
        $position = $stmt->fetch();
        if (!empty($position)) {
            return $position;
        } else {
            return [];
        }
    }
    public static function delete_position($position_id)
    {
        $sql = "DELETE FROM positions WHERE position_id = :position_id";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':position_id', $position_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }
}