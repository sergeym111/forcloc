<?php

class ReplicationsTable
{
    public static function get_replications_by_experiment_id(int $experiment_id): array
    {
        $sql = 'SELECT * FROM replications WHERE experiment_id = :experiment_id';
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt -> bindParam(':experiment_id', $experiment_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
        $replications = $stmt->fetchAll();
        if (!empty($replications)) {
            return $replications;
        } else {
            return [];
        }
    }
}