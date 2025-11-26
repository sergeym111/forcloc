<?php

class ResearchersTable
{
    public static function create_researcher($researcher)
    {
        $salt = ResearchersTable::get_salt();
        $researcher['password'] .= $salt;
        $hashedPassword = ResearchersTable::get_hashed_password($researcher['password']);
        $sql = "INSERT INTO `researchers` (name, email, position_id, role_id, department_id, password, salt)
                VALUES (:name, :email, :position_id, :role_id, :department_id, :password, :salt)";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':name', $researcher['researcher_name'], PDO::PARAM_STR);
            $stmt->bindValue(':email', $researcher['email'], PDO::PARAM_STR);
            $stmt->bindValue(':position_id', intval($researcher['position_id']), PDO::PARAM_INT);
            $stmt->bindValue(':role_id', intval($researcher['role_id']), PDO::PARAM_INT);
            $stmt->bindValue(':department_id', intval($researcher['department_id']), PDO::PARAM_INT);
            $stmt->bindValue(':password', $hashedPassword, PDO::PARAM_STR);
            $stmt->bindValue(':salt', $salt, PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }

    public static function edit_researcher($researcher)
    {
        $salt = ResearchersTable::get_salt();
        $researcher['password'] .= $salt;
        $hashedPassword = ResearchersTable::get_hashed_password($researcher['password']);
        $sql = "UPDATE researchers SET name = :name, email = :email, position_id = :position_id, role_id = :role_id, 
                       department_id = :department_id, password = :password, salt = :salt WHERE researcher_id = :researcher_id";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':researcher_id', intval($researcher['researcher_id']), PDO::PARAM_INT);
            $stmt->bindValue(':name', $researcher['researcher_name'], PDO::PARAM_STR);
            $stmt->bindValue(':email', $researcher['email'], PDO::PARAM_STR);
            $stmt->bindValue(':position_id', intval($researcher['position_id']), PDO::PARAM_INT);
            $stmt->bindValue(':role_id', intval($researcher['role_id']), PDO::PARAM_INT);
            $stmt->bindValue(':department_id', intval($researcher['department_id']), PDO::PARAM_INT);
            $stmt->bindValue(':password', $hashedPassword, PDO::PARAM_STR);
            $stmt->bindValue(':salt', $salt, PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }

    public static function delete_researcher($researcher_id)
    {
        $sql = "DELETE FROM researchers WHERE researcher_id = :researcher_id";
        try {
            $stmt = DataBase::get_connection()->prepare($sql);
            $stmt->bindValue(':researcher_id', $researcher_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
    }
    public static function get_researcher_by_email(string $email):array
    {
        $sql = 'SELECT * FROM `researchers` WHERE `email` = :email LIMIT 1';
        $stmt = DataBase::get_connection()->prepare($sql);
        $stmt -> bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        $researcher = $stmt->fetchAll();
        if (!empty($researcher)) {
            return $researcher;
        } else {
            return [];
        }
    }

    public static function get_salt(): string
    {
        $salt = base64_encode(random_bytes(16));
        return $salt;
    }

    public static function get_hashed_password($password): string
    {
        return md5($password);
    }

    public static function get_all_researchers(): array
    {
        $query =
            "SELECT 
                        r.researcher_id,
                        r.name AS researcher_name,
                        r.email,
                        r.password,
                        r.salt,
                        p.position_name,
                        ro.role_name,
                        ro.description AS role_description,
                        d.department_name,
                        d.description AS department_description
            FROM 
                        researchers r
            LEFT JOIN 
                        positions p ON r.position_id = p.position_id
            LEFT JOIN 
                        roles ro ON r.role_id = ro.role_id
            LEFT JOIN 
                        departments d ON r.department_id = d.department_id";
        try {
            $stmt = DataBase::get_connection()->prepare($query);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
        return $stmt->fetchAll();
    }

    public static function get_researcher_by_id(int $researcher_id): array
    {
        $query = 'SELECT * FROM researchers WHERE researcher_id = :researcher_id LIMIT 1';
        try {
            $stmt = DataBase::get_connection()->prepare($query);
            $stmt -> bindParam(':researcher_id', $researcher_id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "An error occurred. Please try again later.";
            die;
        }
        $researcher = $stmt->fetch();
        if (!empty($researcher)) {
            return $researcher;
        } else {
            return [];
        }
    }

}