<?php 
include 'database_connection.php';

/**
 * Generates pagination links for navigating between pages.
 * This function creates navigation links for a pagination system. It displays "Previous" and 
 * "Next" links along with numbered page links. The links are generated based on the current 
 * page number and total pages.
 * 
 * @param int $current_page The current page number.
 * @param int $total_pages The total number of pages.
 * @param string $section_param The name of the query parameter for page numbers.
 * @param string $section_name The section identifier used in the URL query string.
 * 
 * @return void
 */
function generate_pagination($current_page, $total_pages, $section_param, $section_name) {
	echo '<div class="pagination">';
	if ($current_page > 1) {
			$prev_page = $current_page - 1;
			echo "<a href=\"?section={$section_name}&{$section_param}={$prev_page}\">Previous</a>";
	}
	for ($i = 1; $i <= $total_pages; $i++) {
			if ($i == $current_page) {
					echo "<span class='current-page'>{$i}</span>";
			} else {
					echo "<a href=\"?section={$section_name}&{$section_param}={$i}\">{$i}</a>";
			}
	}
	if ($current_page < $total_pages) {
			$next_page = $current_page + 1;
			echo "<a href=\"?section={$section_name}&{$section_param}={$next_page}\">Next</a>";
	}

	echo '</div>';
}

/**
 * Generates pagination links without a section parameter.
 *
 * This function creates pagination links for navigating through pages without considering 
 * any section identifier in the URL.
 *
 * @param int $current_page The current page number.
 * @param int $total_pages The total number of pages.
 * 
 * @return void
 */
function generate_pagination_without_sections($current_page, $total_pages){
	echo '<div class="pagination">';

    // Previous page link
    if ($current_page > 1) {
        echo '<a href="?page=' . ($current_page - 1) . '">Previous</a>';
    }
    // Links for specific pages
    for ($i = 1; $i <= $total_pages; $i++) {
        if ($i == $current_page) {
            echo '<span class="current-page">' . $i . '</span>'; 
        } else {
            echo '<a href="?page=' . $i . '">' . $i . '</a>';
        }
    }
    // Next page link
    if ($current_page < $total_pages) {
        echo '<a href="?page=' . ($current_page + 1) . '">Next</a>';
    }
    echo '</div>';
}

/**
 * Returns the total number of pages for pagination.
 *
 * @param mysqli $connection The MySQLi database connection object.
 * @param int $items_per_page The number of items to display per page.
 * @param string $tableName The name of the database table to count the items from.
 * 
 * @return int The total number of pages for pagination.
 */
function get_total_pages($connection, $items_per_page, $tableName) {
	$sql_count = "SELECT COUNT(*) AS total_items FROM $tableName";
	$result_count = $connection->query($sql_count);
	$row_count = $result_count->fetch_assoc();
	$total_items = $row_count['total_items'];
	return ceil($total_items / $items_per_page);
}

/**
 * Returns the total number of pages for a specific user.
 *
 * This function calculates the total number of pages based on the total number of items 
 * related to a specific user in the table and the number of items to display per page.
 *
 * @param mysqli $connection The MySQLi database connection object.
 * @param int $items_per_page The number of items to display per page.
 * @param string $tableName The name of the database table to count the items from.
 * @param int $userId The ID of the user to filter the items by.
 * 
 * @return int The total number of pages for pagination specific to the user.
 */
function get_total_pages_by_user($connection, $items_per_page, $tableName, $userId) {
	$sql_count = "SELECT COUNT(*) AS total_items FROM $tableName WHERE $userId = ?";
	$stmt = $connection->prepare($sql_count);
	$stmt->bind_param('i', $userId);
	$stmt->execute();
	$result_count = $stmt->get_result();
	$row_count = $result_count->fetch_assoc();
	$total_items = $row_count['total_items'];
	return ceil($total_items / $items_per_page);
}

/* !!!!!!!!!!!!!!!!!!!DASHBOARD PAGE!!!!!!!!!!!!!!!! */


/**
 * Displays the books in a table format for the dashboard page.
 * 
 * @param mysqli $connection The MySQLi database connection object.
 * @param int $page The current page number for pagination.
 * @param int $items_per_page The number of items to display per page.
 * 
 * @return void
 */
function books_table($connection, $page, $items_per_page) {
		$offset = ($page - 1) * $items_per_page;
		$sql = "SELECT 
		books.book_id, books.book_name, books.book_isbn_number, 
		book_categories.category_name, book_authors.author_name, 
		book_libraries.library_name, books.book_no_of_copy, 
		books.book_status, books.book_added_on

		FROM books 
		JOIN book_categories ON books.book_category = book_categories.category_id
		JOIN book_authors ON books.book_author = book_authors.author_id 
		JOIN book_libraries ON books.book_library = book_libraries.library_id 
		ORDER BY books.book_name ASC
		LIMIT $items_per_page OFFSET $offset";
																			
	$result = $connection->query($sql);
																					
	if ($result->num_rows > 0) {
		while ($row = $result -> fetch_assoc()) {
			echo "
					<tr>
							<td>{$row['book_name']}</td>
							<td>{$row['book_isbn_number']}</td>
							<td>{$row['category_name']}</td>
							<td>{$row['author_name']}</td>
							<td>{$row['library_name']}</td>
							<td>{$row['book_no_of_copy']}</td>
							<td>{$row['book_status']}</td>
							<td>{$row['book_added_on']}</td>";

					if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Admin' || $_SESSION['user_role'] === 'Main Admin')) {
            echo "<td class='admin-only'>
                    <button class='edit-btn' data-id='{$row['book_id']}' data-name='{$row['book_name']}' 
                    data-action='edit-book'
                    data-type='book'>Edit</button>
                    <button class='delete-btn' data-id='{$row['book_id']}' data-name='{$row['book_name']}' 
                    data-type='book'>Delete</button>
                </td>";
            } 		
			echo "</tr>";
		}
	} else {
			echo "<tr><td colspan='9'>No books found</td></tr>";
	}
}


/**
 * Displays the libraries in a table format for the dashboard page.
 * 
 * @param mysqli $connection The MySQLi database connection object.
 * @param int $page The current page number for pagination.
 * @param int $items_per_page The number of items to display per page.
 * 
 * @return void
 */
function libraries_table($connection, $page, $items_per_page) {
	$offset = ($page - 1) * $items_per_page;
	$sql = 
			"SELECT 
			library_id, 
			library_name, 
			library_status,
			library_created_on,  
			library_updated_on 
			FROM book_libraries
			ORDER BY library_name ASC
			LIMIT $items_per_page OFFSET $offset"; 

	$result = $connection->query($sql);

	if ($result -> num_rows > 0) {
			while ($row = $result -> fetch_assoc()) {
					echo "
					<tr>
							<td>{$row['library_name']}</td>
							<td>{$row['library_status']}</td>
							<td>{$row['library_created_on']}</td>
							<td>{$row['library_updated_on']}</td>"; 
							if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Admin' 
							|| $_SESSION['user_role'] === 'Main Admin')) {
							echo "<td class='admin-only'>
									<button class='edit-btn' data-id='{$row['library_id']}' data-name='{$row['library_name']}'
									data-action='edit-library' 
									data-type='library'>Edit</button>
									<button class='delete-btn' data-id='{$row['library_id']}' data-name='{$row['library_name']}' 
									data-type='library'>Delete</button>
							</td>"; }
							
					echo "</tr>";
			}
	} else {
			echo "<tr><td colspan='5'>No libraries found</td></tr>";
	}
}

/**
 * Displays the authors in a table format for the dashboard page.
 *
 * @param mysqli $connection The MySQLi database connection object.
 * @param int $page The current page number for pagination.
 * @param int $items_per_page The number of items to display per page.
 * 
 * @return void
 */
function authors_table($connection, $page, $items_per_page) {
	$offset = ($page - 1) * $items_per_page;
	$sql = 
			"SELECT 
			author_id, 
			author_name, 
			author_status,
			author_created_on,  
			author_updated_on 
			FROM book_authors
			ORDER BY author_name ASC
			LIMIT $items_per_page OFFSET $offset"; 

	$result = $connection->query($sql);

	if ($result -> num_rows > 0) {
			while ($row = $result -> fetch_assoc()) {
					echo "
						<tr>
							<td>{$row['author_name']}</td>
							<td>{$row['author_status']}</td>
							<td>{$row['author_created_on']}</td>
							<td>{$row['author_updated_on']}</td>";

							if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Admin' 
							|| $_SESSION['user_role'] === 'Main Admin')) {
							echo "<td class='admin-only'>
									<button class='edit-btn' data-id='{$row['author_id']}' data-name='{$row['author_name']}' 
									data-action='edit-author'
									data-type='author'>Edit</button>
									<button class='delete-btn' data-id='{$row['author_id']}' data-name='{$row['author_name']}' 
									data-type='author'>Delete</button>
							</td>";
						} 
				echo	"</tr>";
			}
	} else {
			echo "<tr><td colspan='5'>No authors found</td></tr>";
	}}
	


/** 
 * Displays the categories in a table format for the dashboard page.
 *
 * @param mysqli $connection The MySQLi database connection object.
 * @param int $page The current page number for pagination.
 * @param int $items_per_page The number of items to display per page.
 * 
 * @return void
 */
function categories_table($connection, $page, $items_per_page) {
	$offset = ($page - 1) * $items_per_page;
	$sql = 
			"SELECT 
					category_id, 
					category_name, 
					category_status,
					category_created_on,  
					category_updated_on 
			FROM book_categories
			ORDER BY category_name ASC
			LIMIT $items_per_page OFFSET $offset"; 

	$result = $connection->query($sql);

	if ($result -> num_rows > 0) {
			while ($row = $result -> fetch_assoc()) {
					echo "
					<tr>
							<td>{$row['category_name']}</td>
							<td>{$row['category_status']}</td>
							<td>{$row['category_created_on']}</td>
							<td>{$row['category_updated_on']}</td>"; 

							if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Admin' 
							|| $_SESSION['user_role'] === 'Main Admin')) {
							echo "<td class='admin-only'>
									<bsutton class='edit-btn' data-id='{$row['category_id']}' data-name='{$row['category_name']}' 
									data-action='edit-category'
									data-type='category'>Edit</bsutton>
									<button class='delete-btn' data-id='{$row['category_id']}' data-name='{$row['category_name']}' 
									data-type='category'>Delete</button>
							</td>"; }
					echo "</tr>";
			}
	} else {
			echo "<tr><td colspan='5'>No categories found</td></tr>";
	}
}

/**
 * Outputs a dropdown list of authors.
 *
 * @param mysqli $connection The MySQLi database connection object.
 * 
 * @return void
 */
function author_dropdown($connection) {
	$sql = "
		SELECT author_name FROM book_authors 
		WHERE author_status = 'Enable'
		ORDER BY author_name ASC"; 

	$result = $connection -> query($sql);

	while ($row = $result -> fetch_assoc()) {
		echo "<option value='{$row['author_name']}'>{$row['author_name']}</option>";
	}
}


/**
 * Outputs a dropdown list of categories.
 * 
 * @param mysqli $connection The MySQLi database connection object.
 * 
 * @return void
 */
function category_dropdown($connection) {
	$sql = "
		SELECT category_name FROM book_categories
		WHERE category_status = 'Enable'
		ORDER BY category_name ASC"; 

	$result = $connection -> query($sql);

	while ($row = $result -> fetch_assoc()) {
		echo "<option value='{$row['category_name']}'>{$row['category_name']}</option>";
	}
}

/**
 * Outputs a dropdown list of libraries.
 *
 * @param mysqli $connection The MySQLi database connection object.
 * 
 * @return void
 */
function library_dropdown($connection) {
	$sql = "
		SELECT library_name FROM book_libraries
		WHERE library_status = 'Enable'
		ORDER BY library_name ASC"; 

	$result = $connection -> query($sql);

	while ($row = $result -> fetch_assoc()) {
		echo "<option value='{$row['library_name']}'>{$row['library_name']}</option>";
	}
}

/* CREATING ISSUE WINDOW */

/**
 * Outputs a dropdown list of users.
 * 
 * @param mysqli $connection The MySQLi database connection object.
 * 
 * @return void
 */
function users_dropdown($connection) {
	$sql = "
		SELECT user_id, user_name FROM user
		ORDER BY user_name ASC"; 

	$result = $connection->query($sql);

	while ($row = $result->fetch_assoc()) {
		echo "<option value='{$row['user_id']}'>{$row['user_name']}</option>";
	}
}

/**
 * Creates a dropdown list of libraries for the issue creation form.
 *
 * @param mysqli $connection The MySQLi database connection object.
 * 
 * @return string The HTML string containing <option> elements for each library.
 */
function create_issue_library_dropdown($connection) {
	$query = "SELECT library_id, library_name FROM book_libraries
	ORDER BY library_name ASC";
	$result = $connection->query($query);
	
	$options = '';
	while ($row = $result->fetch_assoc()) {
			$options .= "<option value='{$row['library_id']}'>{$row['library_name']}</option>";
	}
	
	return $options;
}

/* BOOKS DROPDOWN AFTER CHOOSING LIBRARY */

if (isset($_GET['library_id'])) {
	$libraryId = $_GET['library_id'];
	fetch_books_by_library($connection, $libraryId);
	exit; 
}

/**
 * Fetches books based on the selected library.
 *
 * This function is triggered by an AJAX request to return a list of books
 * from a specific library that have copies available. It uses the library ID
 * to query the books from the database and return them as JSON.
 *
 * @param mysqli $connection The MySQLi database connection object.
 * @param int $libraryId The ID of the library from which books will be fetched.
 * 
 * @return void Outputs a JSON response containing the list of books.
 */
function fetch_books_by_library($connection, $libraryId) {
	$query = "SELECT book_id AS id, 
	book_name AS name 
	FROM books 
	WHERE book_library = ? AND book_no_of_copy > 0";

	$stmt = $connection->prepare($query);
	$stmt->bind_param('i', $libraryId);
	$stmt->execute();
	$result = $stmt->get_result();

	$books = [];
	while ($row = $result->fetch_assoc()) {
			$books[] = $row;
	}

	header('Content-Type: application/json');
	echo json_encode(['books' => $books]);
	$stmt->close();
}

/* !!!!!!!!!!!!!!!!!!!! USERS PAGE !!!!!!!!!!!!!!!!!!!! */

/**
 * Displays a table of users with options to change roles.
 *
 * @param mysqli $connection The MySQLi database connection object.
 * @param int $page The current page number for pagination.
 * @param int $items_per_page The number of items to display per page.
 * 
 * @return void Outputs the HTML of the user table.
 */
function users_table($connection, $page, $items_per_page) {
	$offset = ($page - 1) * $items_per_page;
	$sql = "SELECT 
			user.user_id,
			user.user_name, user.user_profile_pic, 
			user.user_email_address, user.user_role, 
			user.user_created_on
			FROM user ORDER BY user_name
			LIMIT $items_per_page OFFSET $offset";

	$result = $connection->query($sql);

	if ($result->num_rows > 0) {
			while ($row = $result->fetch_assoc()) {
					$profilePicHTML = $row['user_profile_pic']
						? "<img src='{$row['user_profile_pic']}' alt='{$row['user_name']}' class='small-profile-pic' />"
						: "<span>No Image</span>";

					$buttonHTML = $row['user_role'] === 'User'
							? "<button class='edit-btn make-admin-btn' data-user-id='{$row['user_id']}'>Make Admin</button>"
							: "<span>This user is already an admin</span>";
					echo "
							<tr>
									<td>{$row['user_name']}</td>
									<td>{$profilePicHTML}</td>
									<td>{$row['user_email_address']}</td>
									<td>{$row['user_role']}</td>
									<td>{$row['user_created_on']}</td>
									<td>$buttonHTML</td>
							</tr>
					";
			}
	} else {
			echo "<tr><td colspan='6'>No users found</td></tr>";
	}
}

/**
 * Updates the role of a user to 'Admin'.
 *
 * This function handles the AJAX request to change a user's role to 'Admin'. 
 * It updates the user role in the database and returns a success or failure message.
 *
 * @param mysqli $connection The MySQLi database connection object.
 * @param int $user_id The ID of the user whose role is to be changed.
 * 
 * @return void Outputs a JSON response with the result of the update operation.
 */
if (isset($_POST['action']) && $_POST['action'] == 'changeUserRole') {
  $user_id = intval($_POST['user_id']);
	$updateUserRoleSQL = "UPDATE user SET user_role = 'Admin' WHERE user_id = $user_id";
	if ($connection->query($updateUserRoleSQL) === TRUE) {
		echo json_encode(['success' => true]);
	} else {
		echo json_encode(['success' => false, 'message' => 'Failed to update user role.']);
	}
  exit;
}

/* !!!!!!!!!!!!!!!!!!!! ISSUES PAGE !!!!!!!!!!!!!!!!!!!! */

/**
 * Displays a table of book issues with status and return date.
 *
 * @param mysqli $connection The MySQLi database connection object.
 * @param int $page The current page number for pagination.
 * @param int $items_per_page The number of items to display per page.
 * 
 * @return void Outputs the HTML for the issues table.
 */
function issues_table($connection, $page, $items_per_page) {
	$offset = ($page - 1) * $items_per_page;
	$sql = $sql = "SELECT 
		book_issues.issue_book_id,
		book_issues.issue_created, book_issues.issue_return_date, 
		book_issues.issue_book_status, books.book_name, books.book_id, 
		user.user_name, book_libraries.library_name
		FROM book_issues
		JOIN books 
		ON book_issues.book_id = books.book_id
		JOIN user 
		ON book_issues.user_id = user.user_id
		JOIN book_libraries
		ON books.book_library = book_libraries.library_id
		ORDER BY book_issues.issue_created DESC
		LIMIT $items_per_page OFFSET $offset";
																	
	$result = $connection->query($sql);
																				
	if ($result->num_rows > 0) {
	while ($row = $result -> fetch_assoc()) {

		$statusClass = $row['issue_book_status'] === 'Not Returned' 
                ? 'issue-status-red' 
                : 'issue-status-green';

		if ($row['issue_book_status'] === 'Not Returned') {
			$buttonHTML = "
				<input type='hidden' class='issue-id' value='{$row['issue_book_id']}'>
				<button class='edit-btn close-issue-btn'>Make Returned</button>
			";
		} else {
			$buttonHTML = "<span class='issue-status-green'>The book was returned</span>";
		}

		echo "
				<tr>
						<td>{$row['user_name']}</td>
						<td>{$row['library_name']}</td>
						<td data-book-id='{$row['book_id']}'>{$row['book_name']}</td>
						<td>{$row['issue_created']}</td>
						<td>{$row['issue_return_date']}</td>
						<td class='{$statusClass}'>{$row['issue_book_status']}</td>
						<td>{$buttonHTML}</td>
				</tr>
				";
		}
		} else {
		echo "<tr><td colspan='9'>No users found</td></tr>";
		}
}

/**
 * Marks a book issue as returned and updates the available book copies.
 *
 * @param mysqli $connection The MySQLi database connection object.
 * @param int $issue_id The ID of the issue to close.
 * @param int $book_id The ID of the book whose availability needs to be updated.
 * 
 * @return void Outputs a JSON response indicating success or failure.
 */
if (isset($_POST['action']) && $_POST['action'] == 'closeIssue') {
  $issue_id = intval($_POST['issue_id']);
  $book_id = intval($_POST['book_id']);
  $updateBookSQL = "UPDATE books SET book_no_of_copy = book_no_of_copy + 1 WHERE book_id = $book_id";
  if ($connection->query($updateBookSQL) === TRUE) {
    $updateIssueSQL = "UPDATE book_issues SET issue_book_status = 'Returned' WHERE issue_book_id = $issue_id";
    if ($connection->query($updateIssueSQL) === TRUE) {
      echo json_encode(['success' => true]);
    } else {
      echo json_encode(['success' => false, 'message' => 'Failed to update issue status.']);
    }
  } else {
    echo json_encode(['success' => false, 'message' => 'Failed to update book count.']);
  }
  exit;
}

/* !!!!!!!!!!!!!!!!!!!!!!! STATISTICS PAGE !!!!!!!!!!!!!!!!!!!! */

/**
 * Counts the total number of records with a specific status in a given table.
 *
 * @param mysqli $connection The MySQLi database connection object.
 * @param string $table The name of the table to query.
 * @param string $column The column to count.
 * @param string $status_column The column that holds the status value.
 * @param string $status_value The value of the status to filter by.
 * 
 * @return int The count of records that match the status.
 */
function count_total($connection, $table, $column, $status_column, $status_value) {
	$sql = "
	SELECT COUNT($column) 
	AS Count 
	FROM $table 
	WHERE $status_column = ?";

	$stmt = $connection->prepare($sql);
	$stmt->bind_param('s', $status_value);
	$stmt->execute();
	$result = $stmt->get_result();

	if ($result && $row = $result->fetch_assoc()) {
		return $row['Count'];
	}

	return 0;
}

/**
 * Counts the total number of book issues in the system.
 *
 * This function counts the total number of book issues, regardless of their status.
 *
 * @param mysqli $connection The MySQLi database connection object.
 * 
 * @return int The total number of book issues.
 */
function count_total_issues($connection) {
	$sql = "
	SELECT COUNT(issue_book_id) 
	AS Count 
	FROM book_issues";

	$result = $connection->query($sql);

	if ($result && $row = $result->fetch_assoc()) {
		return $row['Count']; 
	}

	return 0;
}


/* !!!!!!!!!!!!!! MY ISSUES PAGE !!!!!!!!!!!!!!!!!!!!! */

/**
 * Displays a table of issues for a specific user.
 *
 * @param mysqli $connection The MySQLi database connection object.
 * @param int $userId The ID of the user whose issues will be displayed.
 * @param int $page The current page number for pagination.
 * @param int $items_per_page The number of items to display per page.
 * 
 * @return void Outputs the HTML for the user's issues table.
 */
function my_issues_table($connection, $userId, $page, $items_per_page) {
	$offset = ($page - 1) * $items_per_page;
	$sql = "SELECT 
			book_issues.issue_created,
			book_issues.issue_return_date,
			book_issues.issue_book_status,
			books.book_name,
			book_libraries.library_name
		FROM book_issues
		JOIN books ON book_issues.book_id = books.book_id
		JOIN book_libraries ON books.book_library = book_libraries.library_id
		WHERE book_issues.user_id = ?
		ORDER BY book_issues.issue_created DESC
		LIMIT $items_per_page OFFSET $offset";
																	
	$stmt = $connection->prepare($sql); 
	$stmt->bind_param('i', $userId); 
	$stmt->execute();
	$result = $stmt->get_result();

	if ($result->num_rows > 0) {
	while ($row = $result -> fetch_assoc()) {
		$statusClass = $row['issue_book_status'] === 'Not Returned' ? 'issue-status-red' : 'issue-status-green';
		echo "
				<tr>
						<td>{$row['library_name']}</td>
						<td>{$row['book_name']}</td>
						<td>{$row['issue_created']}</td>
						<td>{$row['issue_return_date']}</td>
						<td class='$statusClass'>{$row['issue_book_status']}</td>";
						if ($row['issue_book_status'] === 'Not Returned') {
							echo "<td>" . calculateRemainingDays($row['issue_return_date']) . "</td>";
						} else {
							echo "<td class='issue-status-green'>Already returned</td>";
						}
				"</tr>";
		}} else {
		echo "<tr><td colspan='9'>You have no issues</td></tr>";
		}
}

/**
 * Calculates the number of remaining days for returning a book.
 *
 * @param string $returnDate The return date of the book.
 * 
 * @return string HTML representation of the remaining days or late days.
 */
function calculateRemainingDays($returnDate) {
	$today = new DateTime();
	$return = new DateTime($returnDate);

	$interval = $today->diff($return);
	$days = $interval->days;
	$isLate = $today > $return;

	if ($days === 0) {
		return "<span class='issue-status-red'>Due today</span>";
	} elseif ($isLate) {
		return "<span class='issue-status-red'>You are $days day(s) late in returning</span>";
	} else {
		return "<span class='issue-status-green'>$days day(s) left</span>";
	} 
}
?>

