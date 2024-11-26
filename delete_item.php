<?php
/**
 * 
 * This script handles the deletion of various items (books, authors, categories, and libraries)
 * in a library management system. It processes a JSON POST request and performs a deletion 
 * operation based on the item type specified in the request.
 *
 */
require 'database_connection.php';
header('Content-Type: application/json');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['action']) || $data['action'] !== 'delete') {
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
        exit;
    }

    $id = intval($data['id']);
    $type = $data['type'];

    switch($type) {
        case 'book':
            $query = "DELETE FROM books WHERE book_id = ?";
            $stmt = $connection->prepare($query);
            $stmt->bind_param('i', $id);
            break;
        case 'author':
            $query = "DELETE FROM book_authors WHERE author_id = ?";
            $stmt = $connection->prepare($query);
            $stmt->bind_param('i', $id);
            break;
        case 'category':
            $query = "DELETE FROM book_categories WHERE category_id = ?";
            $stmt = $connection->prepare($query);
            $stmt->bind_param('i', $id);
            break;
        case 'library':
            $query = "DELETE FROM book_libraries WHERE library_id = ?";
            $stmt = $connection->prepare($query);
            $stmt->bind_param('i', $id);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid item type.']);
            exit;
    }

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database update failed.']);
    }

    $stmt->close();
    $connection->close();
} else {

    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
