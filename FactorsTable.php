<?php

class FactorsTable
{
    public static function get_factors_by_experiment_id(int $experiment_id): array
    {
        $sql = 'SELECT * FROM factors WHERE experiment_id = :experiment_id';
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt -> bindParam(':experiment_id', $experiment_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
        $factors = $stmt->fetchAll();
        if (!empty($factors)) {
            return $factors;
        } else {
            return [];
        }
    }
}