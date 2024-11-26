<?php 
    /**
     * Displays various statistics related to the library system, 
     * such as the total number of books issued, returned, enabled books, authors, categories, and libraries.
     *
     */
	include 'header.php';
    include 'functions.php';
?>

<body>
    <div class="stats-container">

        <div class="stat-card stat-book-issue">
            <h2><?php echo count_total_issues($connection); ?></h2>
            <p>Total Books Issued</p>
        </div>


        <div class="stat-card stat-book-returned">
            <h2><?php echo count_total($connection, 'book_issues', 'issue_book_id', 
            'issue_book_status', 'Returned'); ?></h2>
            <p>Total Books Returned</p>
        </div>


        <div class="stat-card stat-book-not-returned">
            <h2><?php echo count_total($connection, 'book_issues', 'issue_book_id', 
            'issue_book_status', 'Not Returned'); ?></h2>
            <p>Total Books Not Returned</p>
        </div>

        <div class="stat-card stat-books-total">
            <h2><?php echo count_total($connection, 'books', 'book_id', 
            'book_status', 'Enable'); ?></h2>
            <p>Total Enabled Books</p>
        </div>

        <div class="stat-card stat-authors-total">
            <h2><?php echo count_total($connection, 'book_authors', 'author_id', 
            'author_status', 'Enable'); ?></h2>
            <p>Total Enabled Authors</p>
        </div>

        <div class="stat-card stat-categories-total">
            <h2><?php echo count_total($connection, 'book_categories', 'category_id', 
            'category_status', 'Enable'); ?></h2>
            <p>Total Enabled Categories</p>
        </div>

        <div class="stat-card stat-libraries-total">
            <h2><?php echo count_total($connection, 'book_libraries', 
            'library_id', 'library_status', 'Enable'); ?></h2>
            <p>Total Enabled Libraries</p>
        </div>

    </div>

</body>