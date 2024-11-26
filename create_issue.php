<?php

/**
 * PHP Script to handle book issue transactions.
 * 
 * Processes book issue requests by inserting a record into the `book_issues` table.
 */

include 'database_connection.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);


$libraryId = $data['library'];
$userId = $data['user'];
$bookId = $data['book'];
$returnDate = $data['return'];
$connection->begin_transaction();

try {
    /**
     * Insert a new book issue into the 'book_issues' table.
     * 
     * This section creates a new issue record and decreases the book's available
     * copy count if successful.
     * 
     * @var int    $bookId     ID of the book being issued.
     * @var int    $userId     ID of the user issuing the book.
     * @var string $returnDate The expected return date for the book.
     */
    $query = "INSERT INTO book_issues (book_id, user_id, issue_return_date) VALUES (?, ?, ?)";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("iis", $bookId, $userId, $returnDate);

    if ($stmt->execute()) {
        $updateQuery = "UPDATE books SET book_no_of_copy = book_no_of_copy - 1 WHERE book_id = ?";
        $updateStmt = $connection->prepare($updateQuery);
        $updateStmt->bind_param("i", $bookId);

        if ($updateStmt->execute()) {
            $connection->commit();
            echo json_encode(['success' => true, 'message' => 'Issue created successfully']);
        } else {
            $connection->rollback();
            echo json_encode(['success' => false, 'message' => 'Failed to update book copies']);
        }

        $updateStmt->close();
    } else {
        $connection->rollback();
        echo json_encode(['success' => false, 'message' => 'Failed to create issue']);
    }

    $stmt->close();
} catch (Exception $e) {
    $connection->rollback();
    echo json_encode(['success' => false, 'message' => 'Transaction failed: ' . $e->getMessage()]);
}

$connection->close();

?>
