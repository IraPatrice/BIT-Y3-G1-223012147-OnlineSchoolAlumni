
<?php

require_once __DIR__ . '/../../config/db.php';

class Event {

    public static function getAll() {
        global $pdo;

        $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById($id) {
        global $pdo;

        $stmt = $pdo->prepare("SELECT * FROM events WHERE event_id = ?");
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        global $pdo;

        $sql = "INSERT INTO events (title, event_date, venue, description)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $data['title'],
            $data['event_date'],
            $data['venue'],
            $data['description']
        ]);
    }

    public static function update($id, $data) {
        global $pdo;

        $sql = "UPDATE events
                SET title = ?, event_date = ?, venue = ?, description = ?
                WHERE event_id = ?";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            $data['title'],
            $data['event_date'],
            $data['venue'],
            $data['description'],
            $id
        ]);
    }

    public static function delete($id) {
        global $pdo;

        $stmt = $pdo->prepare("DELETE FROM events WHERE event_id = ?");

        return $stmt->execute([$id]);
    }
}
