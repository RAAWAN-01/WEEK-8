<?php
require_once __DIR__ . '/../models/employee.php';

function handleEmployeeRequest()
{
    $action = $_GET['action'] ?? 'index';

    if ($action === 'store' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        insertEmployee(
            $_POST['name'] ?? '',
            $_POST['title'] ?? '',
            $_POST['skills'] ?? ''
        );
        header("Location: index.php");
        exit;
    }

    if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        updateEmployee(
            $_POST['id'] ?? '',
            $_POST['name'] ?? '',
            $_POST['title'] ?? '',
            $_POST['skills'] ?? ''
        );
        header("Location: index.php");
        exit;
    }

    if ($action === 'delete') {
        $id = $_GET['id'] ?? null;
        if ($id) {
            deleteEmployee($id);
        }
        header("Location: index.php");
        exit;
    }

    if ($action === 'edit') {
        $id = $_GET['id'] ?? null;
        return [
            'view' => 'employee.edit',
            'employee' => $id ? getEmployeeById($id) : null,
        ];
    }

    if ($action === 'create') {
        return ['view' => 'employee.create'];
    }

    // Default: index
    return [
        'view' => 'employee.index',
        'employees' => getAllEmployees(),
    ];
}
