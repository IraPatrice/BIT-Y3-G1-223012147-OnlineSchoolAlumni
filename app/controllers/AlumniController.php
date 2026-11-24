
<?php

require_once __DIR__ . '/../models/Alumni.php';

class AlumniController {

    public static function index() {
        return Alumni::getAll();
    }

    public static function show($id) {
        return Alumni::findById($id);
    }

    public static function store($data) {

        $fullName = trim($data['full_name'] ?? '');
        $graduationYear = $data['graduation_year'] ?? '';
        $course = trim($data['course'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $email = trim($data['email'] ?? '');

        if (
            $fullName === '' ||
            $graduationYear === '' ||
            $course === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            return false;
        }

        if (
            !ctype_digit((string) $graduationYear) ||
            (int) $graduationYear < 1901 ||
            (int) $graduationYear > 2155
        ) {
            return false;
        }

        return Alumni::create([
            'full_name' => $fullName,
            'graduation_year' => $graduationYear,
            'course' => $course,
            'phone' => $phone,
            'email' => $email
        ]);
    }

    public static function update($id, $data) {

        $fullName = trim($data['full_name'] ?? '');
        $graduationYear = $data['graduation_year'] ?? '';
        $course = trim($data['course'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $email = trim($data['email'] ?? '');

        if (
            $fullName === '' ||
            $graduationYear === '' ||
            $course === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            return false;
        }

        if (
            !ctype_digit((string) $graduationYear) ||
            (int) $graduationYear < 1901 ||
            (int) $graduationYear > 2155
        ) {
            return false;
        }

        return Alumni::update($id, [
            'full_name' => $fullName,
            'graduation_year' => $graduationYear,
            'course' => $course,
            'phone' => $phone,
            'email' => $email
        ]);
    }

    public static function destroy($id) {
        if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
            return false;
        }

        return Alumni::delete($id);
    }
}
