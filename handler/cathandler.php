<?php
include("../partials/connect.php");

// Handle category addition
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $name = trim($_POST['name']);
                if (!empty($name)) {
                    $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
                    $stmt->bind_param("s", $name);
                    if ($stmt->execute()) {
                        header("Location: ../admin/categories.php?success=1");
                        exit();
                    } else {
                        header("Location: ../admin/categories.php?error=1");
                        exit();
                    }
                }
                break;

            case 'edit':
                $id = intval($_POST['id']);
                $name = trim($_POST['name']);
                if (!empty($name) && $id > 0) {
                    $stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
                    $stmt->bind_param("si", $name, $id);
                    if ($stmt->execute()) {
                        header("Location: ../admin/categories.php?success=2");
                        exit();
                    } else {
                        header("Location: ../admin/categories.php?error=2");
                        exit();
                    }
                }
                break;

            case 'delete':
                $id = intval($_POST['id']);
                if ($id > 0) {
                    // Check if category has products
                    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = ?");
                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $count = $result->fetch_assoc()['count'];

                    if ($count > 0) {
                        header("Location: ../admin/categories.php?error=3");
                        exit();
                    }

                    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
                    $stmt->bind_param("i", $id);
                    if ($stmt->execute()) {
                        header("Location: ../admin/categories.php?success=3");
                        exit();
                    } else {
                        header("Location: ../admin/categories.php?error=4");
                        exit();
                    }
                }
                break;
        }
    }
}

// Handle GET requests for category operations
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['action']) && $_GET['action'] === 'get') {
        $id = intval($_GET['id']);
        if ($id > 0) {
            $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $category = $result->fetch_assoc();
            header('Content-Type: application/json');
            echo json_encode($category);
            exit();
        }
    }
}
?> 