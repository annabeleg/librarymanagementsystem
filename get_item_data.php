<?php
/**
 * Fetches and returns details of a specific item based on the type.
 *
 * This script handles a request to fetch details of a specific item based on its
 * type (book, category, author, or library) and the provided ID. 
 * 
 * @param int $_GET['id'] The ID of the item to fetch.
 * @param string $_GET['type'] The type of the item to fetch (book, category, author, library).
 * 
 * @return void Outputs a JSON object containing the item details or an error message.
 */

include 'database_connection.php';


$itemId = $_GET['id'];
$itemType = $_GET['type'];


// Fetch data based on item type
switch ($itemType) {
    case 'book':
            $query = " SELECT 
            b.book_name AS name,
            c.category_name AS category,
            a.author_name AS author,
            l.library_name AS library,
            b.book_isbn_number AS isbn,
            b.book_no_of_copy AS copies,
            b.book_status AS status
            FROM 
                books b
            LEFT JOIN 
                book_categories c ON b.book_category = c.category_id
            LEFT JOIN 
                book_authors a ON b.book_author = a.author_id
            LEFT JOIN 
                book_libraries l ON b.book_library = l.library_id
            WHERE 
                b.book_id = ?";
        break;
    case 'category':
        $query = "SELECT category_name AS name, 
        category_status AS status 
        FROM book_categories WHERE category_id = ?";
        break;
    case 'author':
        $query = "SELECT author_name AS name, 
        author_status AS status 
        FROM book_authors WHERE author_id = ?";
        break;
    case 'library':
        $query = "SELECT library_name AS name, 
        library_status AS status 
        FROM book_libraries WHERE library_id = ?";
        break;
    default:
        echo json_encode(['error' => 'Invalid item type']);
        exit;
}

$stmt = $connection->prepare($query);
$stmt->bind_param('i', $itemId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
	echo json_encode($result->fetch_assoc());
} else {
	echo json_encode(['error' => 'Item not found']);
}

$stmt->close();
$connection->close();
?>
