
<?php

require_once __DIR__ . '/../models/Donation.php';

class DonationController {

    public static function index() {
        return Donation::getAll();
    }

    public static function show($id) {
        if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
            return false;
        }

        return Donation::findById($id);
    }

    public static function store($data) {

        $alumniId = filter_var(
            $data['alumni_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        $eventId = $data['event_id'] ?? '';
        $amount = $data['amount'] ?? '';

        if (!$alumniId || $alumniId < 1) {
            return false;
        }

        if (!is_numeric($amount) || (float) $amount <= 0) {
            return false;
        }

        if (
            $eventId !== '' &&
            (!filter_var($eventId, FILTER_VALIDATE_INT) || (int) $eventId < 1)
        ) {
            return false;
        }

        return Donation::create([
            'alumni_id' => $alumniId,
            'event_id' => $eventId,
            'amount' => $amount
        ]);
    }

    public static function update($id, $data) {

        if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
            return false;
        }

        $alumniId = filter_var(
            $data['alumni_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        $eventId = $data['event_id'] ?? '';
        $amount = $data['amount'] ?? '';

        if (!$alumniId || $alumniId < 1) {
            return false;
        }

        if (!is_numeric($amount) || (float) $amount <= 0) {
            return false;
        }

        if (
            $eventId !== '' &&
            (!filter_var($eventId, FILTER_VALIDATE_INT) || (int) $eventId < 1)
        ) {
            return false;
        }

        return Donation::update($id, [
            'alumni_id' => $alumniId,
            'event_id' => $eventId,
            'amount' => $amount
        ]);
    }

    public static function destroy($id) {

        if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
            return false;
        }

        return Donation::delete($id);
    }
}
