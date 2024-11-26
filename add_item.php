<?php

/**
 * PHP Script to handle different item types (book, author, category, library) 
 * and insert them into the corresponding database tables.
 * 
 * The script expects JSON input data and processes it based on the 'type' field.
 * Depending on the type, it handles specific attributes and performs a database insertion.
 */

include 'database_connection.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$itemType = $data['type'];
$itemName = $data['name'];
$itemStatus = $data['status'];


switch ($itemType) {
    case 'book': // If the item type is 'book'

        /**
         * Handle 'book' type insertion.
         * 
         * This section processes book-related data and inserts it into the 'books' table.
         * 
         * @var string $isbn     ISBN number of the book.
         * @var string $author   Name of the author.
         * @var string $category Category of the book.
         * @var string $library  Library where the book is located.
         * @var int    $copies   Number of copies of the book.
         * @var int    $authorId Author ID fetched from the database.
         * @var int    $categoryId Category ID fetched from the database.
         * @var int    $libraryId Library ID fetched from the database.
         */

        $isbn = $data['isbn'];
        $author = $data['author'];
        $category = $data['category'];
        $library = $data['library'];
        $copies = $data['copies'];

        // Fetch the author ID by name
        $authorQuery = "SELECT author_id FROM book_authors WHERE author_name = ? ";
        $authorStmt = $connection->prepare($authorQuery);
        $authorStmt->bind_param('s', $author);
        $authorStmt->execute();
        $authorStmt->bind_result($authorId);
        $authorStmt->fetch();
        $authorStmt->close();

        // Fetch the category ID by name
        $categoryQuery = "SELECT category_id FROM book_categories WHERE category_name = ? ";
        $categoryStmt = $connection->prepare($categoryQuery);
        $categoryStmt->bind_param('s', $category);
        $categoryStmt->execute();
        $categoryStmt->bind_result($categoryId);
        $categoryStmt->fetch();
        $categoryStmt->close();

        // Fetch the library ID from the database using the provided library name
        $libraryQuery = "SELECT library_id FROM book_libraries WHERE library_name = ? ";
        $libraryStmt = $connection->prepare($libraryQuery);
        $libraryStmt->bind_param('s', $library);
        $libraryStmt->execute();
        $libraryStmt->bind_result($libraryId);
        $libraryStmt->fetch();
        $libraryStmt->close();

        // Insert a new book record using the gathered IDs for author, category, and library
        $query = "INSERT INTO books (book_name, book_isbn_number, book_author, 
				book_category, book_library, book_no_of_copy, book_status, book_updated_on) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, NULL)";
	
        $stmt = $connection->prepare($query);

        $stmt->bind_param('ssiiiis', $itemName, $isbn, $authorId, $categoryId, 
				$libraryId, $copies, $itemStatus);

        break;

    case 'author': // If the item type is 'author'
        /**
         * Handle 'author' type insertion.
         * 
         * Inserts a new author into the 'book_authors' table.
         */
        $query = "INSERT INTO book_authors (author_name, author_status, author_updated_on)
				VALUES (?, ?, NULL)";
        $stmt = $connection->prepare($query);
        $stmt->bind_param('ss', $itemName, $itemStatus);
        break;

    case 'category': // If the item type is 'category'
        /**
         * Handle 'category' type insertion.
         * 
         * Inserts a new category into the 'book_categories' table.
         */
        $query = "INSERT INTO book_categories (category_name, category_status, category_updated_on) 
				VALUES (?, ?, NULL)";
        $stmt = $connection->prepare($query);
        $stmt->bind_param('ss', $itemName, $itemStatus);
        break;

    case 'library': // If the item type is 'library'
        /**
         * Handle 'library' type insertion.
         * 
         * Inserts a new library into the 'book_libraries' table.
         */
        $query = "INSERT INTO book_libraries (library_name, library_status, library_updated_on) 
				VALUES (?, ?, NULL)";
        $stmt = $connection->prepare($query);
        $stmt->bind_param('ss', $itemName, $itemStatus);
        break;

    default:
        /**
         * If an invalid item type is provided, return an error response.
         * 
         * @return void
         */
        echo json_encode(['success' => false, 'message' => 'Invalid item type.']);
        exit;
}

/**
 * Executes the prepared statement and returns a JSON response.
 * 
 * @return void
 */
if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database insert failed.']);
}

$stmt->close();
$connection->close();
?>
