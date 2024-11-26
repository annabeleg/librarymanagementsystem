<?php 
/**
 * Updates records in the library management system's database.
 * This script handles updates for books, authors, categories, and libraries.
 */
include 'database_connection.php';

header('Content-Type: application/json');

/**
 * Retrieve and decode the JSON data from the request body.
 * The data should contain the following fields: 
 * - id: The ID of the item being updated
 * - type: The type of item ('book', 'author', 'category', 'library')
 * - name: The new name of the item
 * - status: The new status of the item (e.g., 'enabled', 'disabled')
 * - isbn (for books): The ISBN number of the book
 * - author (for books): The author name for the book
 * - category (for books): The category name for the book
 * - library (for books): The library name for the book
 * - copies (for books): The number of copies available for the book
 */
$data = json_decode(file_get_contents("php://input"), true);

// Extract data
$itemId = $data['id'];
$itemType = $data['type'];
$itemName = $data['name'];
$itemStatus = $data['status'];


if ($itemType == 'book') {

		$isbn = $data['isbn'];
		$authorName = $data['author'];
		$categoryName = $data['category'];
		$libraryName = $data['library'];
		$copies = $data['copies'];
		
		// Retrieve author ID 
		$authorIdQuery = "SELECT author_id FROM book_authors WHERE author_name = ?";
		$authorStmt = $connection -> prepare($authorIdQuery);
		$authorStmt->bind_param('s', $authorName); 
		$authorStmt->execute();
    $authorStmt->bind_result($authorId);
    $authorStmt->fetch();
    $authorStmt->close();

		// Retrieve category ID 
		$categoryIdQuery = "SELECT category_id FROM book_categories WHERE category_name = ?";
		$categoryStmt = $connection -> prepare($categoryIdQuery);
		$categoryStmt->bind_param('s', $categoryName); 
		$categoryStmt->execute();
    $categoryStmt->bind_result($categoryId);
    $categoryStmt->fetch();
    $categoryStmt->close();

		// Retrieve library ID
    $libraryIdQuery = "SELECT library_id FROM book_libraries WHERE library_name = ?";
    $libraryStmt = $connection->prepare($libraryIdQuery);
    $libraryStmt->bind_param('s', $libraryName);
    $libraryStmt->execute();
    $libraryStmt->bind_result($libraryId);
    $libraryStmt->fetch();
    $libraryStmt->close();

		// Ensure all IDs were found
    if (!$authorId || !$categoryId || !$libraryId) {
			echo json_encode(['success' => false, 'message' => 'Invalid author, category, or library name provided.']);
			exit;
		}

		$query = "
        UPDATE books SET 
        book_name = ?, 
        book_isbn_number = ?, 
        book_author = ?, 
        book_category = ?, 
        book_library = ?, 
        book_no_of_copy = ?, 
        book_status = ?
        WHERE book_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('ssiiiisi', $itemName, $isbn, $authorId, $categoryId, $libraryId, $copies, $itemStatus, $itemId);

} else {
	switch($itemType) {
		
		case 'author': 
			$query = "UPDATE book_authors SET 
				author_name = ?, 
				author_status = ? 
				WHERE author_id = ?";
			$stmt = $connection -> prepare($query);
			$stmt->bind_param('ssi', $itemName, $itemStatus, $itemId);
			break; 

			case 'category': 
				$query = "UPDATE book_categories SET 
						category_name = ?, 
						category_status = ? 
						WHERE category_id = ?";
				$stmt = $connection -> prepare($query);
				$stmt->bind_param('ssi', $itemName, $itemStatus, $itemId);
				break; 

			case 'library':
				$query = "UPDATE book_libraries SET 
										library_name = ?, 
										library_status = ? 
									WHERE library_id = ?";
				$stmt = $connection->prepare($query);
				$stmt->bind_param('ssi', $itemName, $itemStatus, $itemId);
				break;

			default:
				echo json_encode(['success' => false, 'message' => 'Invalid item type.']);
				exit;
	} 
}

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database update failed.']);
}

$stmt->close();
$connection->close();

?>

