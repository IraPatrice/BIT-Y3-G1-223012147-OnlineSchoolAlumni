
<?php

require_once __DIR__ . '/../models/Event.php';

class EventController {

    public static function index() {
        return Event::getAll();
    }

    public static function show($id) {
        return Event::findById($id);
    }

    public static function store($data) {

        $title = trim($data['title'] ?? '');
        $eventDate = $data['event_date'] ?? '';
        $venue = trim($data['venue'] ?? '');
        $description = trim($data['description'] ?? '');

        if ($title === '' || $eventDate === '' || $venue === '') {
            return false;
        }

        $date = DateTime::createFromFormat('Y-m-d', $eventDate);

        if (!$date || $date->format('Y-m-d') !== $eventDate) {
            return false;
        }

        return Event::create([
            'title' => $title,
            'event_date' => $eventDate,
            'venue' => $venue,
            'description' => $description
        ]);
    }

    public static function update($id, $data) {

        if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
            return false;
        }

        $title = trim($data['title'] ?? '');
        $eventDate = $data['event_date'] ?? '';
        $venue = trim($data['venue'] ?? '');
        $description = trim($data['description'] ?? '');

        if ($title === '' || $eventDate === '' || $venue === '') {
            return false;
        }

        $date = DateTime::createFromFormat('Y-m-d', $eventDate);

        if (!$date || $date->format('Y-m-d') !== $eventDate) {
            return false;
        }

        return Event::update($id, [
            'title' => $title,
            'event_date' => $eventDate,
            'venue' => $venue,
            'description' => $description
        ]);
    }

    public static function destroy($id) {
        if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
            return false;
        }

        return Event::delete($id);
    }
}
