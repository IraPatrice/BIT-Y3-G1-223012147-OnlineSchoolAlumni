
<?php

require_once __DIR__ . '/../../config/db.php';

class Donation {

    public static function getAll() {
        global $pdo;

        $sql = "SELECT donations.*, alumni.full_name, events.title AS event_title
                FROM donations
                JOIN alumni ON donations.alumni_id = alumni.alumni_id
                LEFT JOIN events ON donations.event_id = events.event_id
                ORDER BY donations.donated_at DESC";

        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById($id) {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT * FROM donations WHERE donation_id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        global $pdo;

        $sql = "INSERT INTO donations (alumni_id, event_id, amount)
                VALUES (?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $data['alumni_id'],
            $data['event_id'] ?: null,
            $data['amount']
        ]);
    }

    public static function update($id, $data) {
        global $pdo;

        $sql = "UPDATE donations
                SET alumni_id = ?, event_id = ?, amount = ?
                WHERE donation_id = ?";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $data['alumni_id'],
            $data['event_id'] ?: null,
            $data['amount'],
            $id
        ]);
    }

    public static function delete($id) {
        global $pdo;

        $stmt = $pdo->prepare(
            "DELETE FROM donations WHERE donation_id = ?"
        );

        return $stmt->execute([$id]);
    }
}
