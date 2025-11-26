<?php

class MeasurementsTable
{
    public static function get_all_measurements()
    {
        $sql = "SELECT 
                    m.measurement_id,
                    m.plot_id,
                    p.experiment_id,
                    e.experiment_name,
                    m.parameter_id,
                    par.name AS parameter_name,
                    par.unit AS parameter_unit,
                    par.is_categorical,  -- исправлено: 'par', а не 'p'
                    m.sample_code,
                    m.value,
                    m.measurement_date,
                    m.researcher_id,
                    r.name AS researcher_name,
                    m.latitude,
                    m.longitude,
                    m.created_at,
                    m.updated_at
                FROM measurements m
                JOIN plots p ON m.plot_id = p.plot_id
                JOIN experiments e ON p.experiment_id = e.experiment_id
                JOIN parameters par ON m.parameter_id = par.parameter_id
                JOIN researchers r ON m.researcher_id = r.researcher_id
                ORDER BY m.measurement_date DESC";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            echo $e;
            die;
        }
        $measurements = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($measurements)) {
            return $measurements;
        } else {
            return [];
        }
    }
}