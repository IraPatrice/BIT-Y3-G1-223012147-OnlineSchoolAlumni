
<?php

require_once __DIR__ . '/../../config/db.php';

class Alumni {

    public static function getAll() {
        global $pdo;

        $stmt = $pdo->query("SELECT * FROM alumni ORDER BY alumni_id DESC");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById($id) {
        global $pdo;

        $stmt = $pdo->prepare("SELECT * FROM alumni WHERE alumni_id = ?");
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        global $pdo;

        $sql = "INSERT INTO alumni
                (full_name, graduation_year, course, phone, email)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $data['full_name'],
            $data['graduation_year'],
            $data['course'],
            $data['phone'],
            $data['email']
        ]);
    }

    public static function update($id, $data) {
        global $pdo;

        $sql = "UPDATE alumni
                SET full_name = ?, graduation_year = ?, course = ?, phone = ?, email = ?
                WHERE alumni_id = ?";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $data['full_name'],
            $data['graduation_year'],
            $data['course'],
            $data['phone'],
            $data['email'],
            $id
        ]);
    }

    public static function delete($id) {
        global $pdo;

        $stmt = $pdo->prepare("DELETE FROM alumni WHERE alumni_id = ?");

        return $stmt->execute([$id]);
    }
}
