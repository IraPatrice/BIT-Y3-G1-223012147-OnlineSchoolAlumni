
<?php

require_once __DIR__ . '/../../app/helpers/functions.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/csrf.php';
require_once __DIR__ . '/../../app/controllers/AlumniController.php';

header('Content-Type: application/json; charset=utf-8');

function apiResponse($status, $data) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

// Check whether the user is logged in
if (!isLoggedIn()) {
    apiResponse(401, [
        'success' => false,
        'message' => 'Please log in to access this resource.'
    ]);
}

$method = $_SERVER['REQUEST_METHOD'];

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    $input = [];
}

// GET: Retrieve alumni records (admins and alumni)
if ($method === 'GET') {

    $id = $_GET['id'] ?? null;

    if ($id !== null) {

        if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
            apiResponse(400, [
                'success' => false,
                'message' => 'A valid alumni ID is required.'
            ]);
        }

        $alumni = AlumniController::show($id);

        if (!$alumni) {
            apiResponse(404, [
                'success' => false,
                'message' => 'Alumni record not found.'
            ]);
        }

        apiResponse(200, [
            'success' => true,
            'data' => $alumni
        ]);
    }

    apiResponse(200, [
        'success' => true,
        'data' => AlumniController::index()
    ]);
}

// Only administrators can create, update or delete alumni
if (in_array($method, ['POST', 'PUT', 'DELETE'], true)) {

    if (!isAdmin()) {
        apiResponse(403, [
            'success' => false,
            'message' => 'Access denied. Administrators only.'
        ]);
    }

    // Verify CSRF token
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (!verifyCsrfToken($token)) {
        apiResponse(403, [
            'success' => false,
            'message' => 'Invalid security token.'
        ]);
    }
}

// POST: Create an alumni record
if ($method === 'POST') {

    if (!AlumniController::store($input)) {
        apiResponse(422, [
            'success' => false,
            'message' => 'Please provide valid alumni information.'
        ]);
    }

    apiResponse(201, [
        'success' => true,
        'message' => 'Alumni registered successfully.'
    ]);
}

// PUT: Update an alumni record
if ($method === 'PUT') {

    $id = $_GET['id'] ?? ($input['alumni_id'] ?? null);

    if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
        apiResponse(400, [
            'success' => false,
            'message' => 'A valid alumni ID is required.'
        ]);
    }

    if (!AlumniController::show($id)) {
        apiResponse(404, [
            'success' => false,
            'message' => 'Alumni record not found.'
        ]);
    }

    if (!AlumniController::update($id, $input)) {
        apiResponse(422, [
            'success' => false,
            'message' => 'Unable to update alumni. Check the information.'
        ]);
    }

    apiResponse(200, [
        'success' => true,
        'message' => 'Alumni updated successfully.'
    ]);
}

// DELETE: Remove an alumni record
if ($method === 'DELETE') {

    $id = $_GET['id'] ?? ($input['alumni_id'] ?? null);

    if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
        apiResponse(400, [
            'success' => false,
            'message' => 'A valid alumni ID is required.'
        ]);
    }

    if (!AlumniController::show($id)) {
        apiResponse(404, [
            'success' => false,
            'message' => 'Alumni record not found.'
        ]);
    }

    try {

        if (!AlumniController::destroy($id)) {
            apiResponse(422, [
                'success' => false,
                'message' => 'Unable to delete alumni.'
            ]);
        }

        apiResponse(200, [
            'success' => true,
            'message' => 'Alumni deleted successfully.'
        ]);

    } catch (PDOException $e) {

        error_log('Alumni API deletion error: ' . $e->getMessage());

        apiResponse(409, [
            'success' => false,
            'message' => 'This alumni record cannot be deleted because related records exist.'
        ]);
    }
}

// Unsupported request method
apiResponse(405, [
    'success' => false,
    'message' => 'Request method not allowed.'
]);
