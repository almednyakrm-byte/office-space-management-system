<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/qamats' => array('GET', 'GET ALL قاعات'),
    '/qamats' => array('POST', 'CREATE قاعة'),
    '/qamats/{id}' => array('GET', 'GET قاعة BY ID'),
    '/qamats/{id}' => array('PUT', 'UPDATE قاعة'),
    '/qamats/{id}' => array('DELETE', 'DELETE قاعة')
);

// Process routes
$match = false;
foreach ($routes as $route => $methods) {
    if (strpos($route, '{id}') !== false && !isset($input['id'])) {
        continue;
    }
    if (strpos($route, '{id}') !== false && isset($input['id'])) {
        $route = str_replace('{id}', $input['id'], $route);
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    if (strpos($route, '{id}') !== false && !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;