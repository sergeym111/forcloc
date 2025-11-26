<?php

class VariantsTable
{
    public static function get_variants_by_experiment_id(int $experiment_id): array
    {
        $sql = 'SELECT * FROM factor_variants WHERE experiment_id = :experiment_id';
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt -> bindParam(':experiment_id', $experiment_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
        $variants = $stmt->fetchAll();
        if (!empty($variants)) {
            return $variants;
        } else {
            return [];
        }
    }
}