<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Get input data
$input_data = json_decode(file_get_contents('php://input'), true);

// Validate input data
if (!isset($input_data['action'])) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
    exit;
}

// Handle CRUD operations
switch ($input_data['action']) {
    case 'get_all':
        // Get all employees
        $stmt = $pdo->prepare('SELECT * FROM موظفين');
        $stmt->execute();
        $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($employees);
        break;

    case 'get_by_id':
        // Get employee by ID
        if (!isset($input_data['id'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }
        $stmt = $pdo->prepare('SELECT * FROM موظفين WHERE id = :id');
        $stmt->bindParam(':id', $input_data['id']);
        $stmt->execute();
        $employee = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($employee) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($employee);
        } else {
            http_response_code(404);
            echo json_encode(array('error' => 'Not found'));
        }
        break;

    case 'create':
        // Create new employee
        if (!isset($input_data['name']) || !isset($input_data['email']) || !isset($input_data['phone'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }
        $name = filter_var($input_data['name'], FILTER_SANITIZE_STRING);
        $email = filter_var($input_data['email'], FILTER_SANITIZE_EMAIL);
        $phone = filter_var($input_data['phone'], FILTER_SANITIZE_NUMBER_INT);
        $stmt = $pdo->prepare('INSERT INTO موظفين (name, email, phone) VALUES (:name, :email, :phone)');
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(array('message' => 'Employee created successfully'));
        } else {
            http_response_code(500);
            echo json_encode(array('error' => 'Internal server error'));
        }
        break;

    case 'update':
        // Update employee
        if (!isset($input_data['id']) || !isset($input_data['name']) || !isset($input_data['email']) || !isset($input_data['phone'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }
        $id = $input_data['id'];
        $name = filter_var($input_data['name'], FILTER_SANITIZE_STRING);
        $email = filter_var($input_data['email'], FILTER_SANITIZE_EMAIL);
        $phone = filter_var($input_data['phone'], FILTER_SANITIZE_NUMBER_INT);
        $stmt = $pdo->prepare('UPDATE موظفين SET name = :name, email = :email, phone = :phone WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(array('message' => 'Employee updated successfully'));
        } else {
            http_response_code(500);
            echo json_encode(array('error' => 'Internal server error'));
        }
        break;

    case 'delete':
        // Delete employee
        if (!isset($input_data['id'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }
        $id = $input_data['id'];
        $stmt = $pdo->prepare('DELETE FROM موظفين WHERE id = :id');
        $stmt->bindParam(':id', $id);
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(array('message' => 'Employee deleted successfully'));
        } else {
            http_response_code(500);
            echo json_encode(array('error' => 'Internal server error'));
        }
        break;

    default:
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        break;
}