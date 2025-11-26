<?php

class PlotsTable
{
    public static function get_plots_by_id(int $experiment_id): array
    {
        $query = '
             SELECT 
              p.plot_id,
              f.name,
              fv.variant_name AS variant,
              r.replication_number AS replication,
              p.qr_code,
              p.description
            FROM 
              plots p
              JOIN factors f ON p.factor_id = f.factor_id
              JOIN factor_variants fv ON p.factor_variant_id = fv.variant_id
              JOIN replications r ON p.replication_id = r.replication_id
            WHERE 
              p.experiment_id = :experiment_id
            ORDER BY 
              p.plot_id;
';
        try {
            $stmt = DataBase::get_connection()->prepare($query);
            $stmt -> bindParam(':experiment_id', $experiment_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            echo $e;
            die;
        }
        $plots = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($plots)) {
            return $plots;
        } else {
            return [];
        }
    }
    public static function create_plots($experiment_id): void
    {
        $factors = FactorsTable::get_factors_by_experiment_id($experiment_id);
        $variants = VariantsTable::get_variants_by_experiment_id($experiment_id);
        $replications = ReplicationsTable::get_replications_by_experiment_id($experiment_id);
        $sql = 'INSERT INTO plots (
                experiment_id, 
                factor_id, 
                factor_variant_id, 
                replication_id, 
                qr_code, 
                description
            ) VALUES (
                :experiment_id, 
                :factor_id, 
                :factor_variant_id, 
                :replication_id, 
                :qr_code, 
                :description
            )';
        $stmt = DataBase::get_connection()->prepare($sql);
        foreach ($factors as $factor) {
            foreach ($variants as $variant) {
                foreach ($replications as $replication) {
                    $data = [
                        ':experiment_id' => $experiment_id,
                        ':factor_id' => $factor['factor_id'],
                        ':factor_variant_id' => $variant['variant_id'],
                        ':replication_id' => $replication['replication_id'],
                        ':qr_code' => null, // Можно указать значение, если нужно
                        ':description' => null // Можно указать значение, если нужно
                    ];

                    // Выполняем запрос
                    $stmt->execute($data);
                }
            }
        }
    }
}