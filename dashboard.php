<?php
/**
 * Main library management system page.
 *
 * This page provides an interface for managing books, categories, authors, and libraries in a library system. 
 * It also handles pagination and admin-specific features for adding new items.
 *
 * Includes:
 * - `header.php`: The header of the page.
 * - `database_connection.php`: Database connection script.
 * - `functions.php`: Utility functions to fetch data and generate pagination.
 */
include 'header.php';
include 'database_connection.php';
include 'functions.php';
    
    // Pagination 
    // Determine current page for each section 
    $books_page = isset($_GET['books_page']) ? (int)$_GET['books_page'] : 1;
    $categories_page = isset($_GET['categories_page']) ? (int)$_GET['categories_page'] : 1;
    $authors_page = isset($_GET['authors_page']) ? (int)$_GET['authors_page'] : 1;
    $libraries_page = isset($_GET['libraries_page']) ? (int)$_GET['libraries_page'] : 1;
    $active_section = isset($_GET['section']) ? $_GET['section'] : 'books';

    $items_per_page = 7; 

?>

<body>
<div class="page-layout">
        <div class="side-bar">
            <div id="side-bar-inner" class="side-bar-inner">
                <ul class="left-menu-container">
                    <li class="left-menu-item-container" data-target="books-section">
                        <a href="?section=books">
                            <span class="left-menu-item-label">
                                <span>Books</span>
                            </span>
                        </a>
                    </li>
                    <li class="left-menu-item-container" data-target="categories-section">
                        <a href="?section=categories">
                            <span class="left-menu-item-label">
                                <span>Categories</span>
                            </span>
                        </a>
                    </li>
                    <li class="left-menu-item-container" data-target="authors-section">
                        <a href="?section=authors">
                            <span class="left-menu-item-label">
                                <span>Authors</span>
                            </span>
                        </a>
                    </li>
                    <li class="left-menu-item-container" data-target="libraries-section">
                        <a href="?section=libraries">
                            <span class="left-menu-item-label">
                                <span>Libraries</span>
                            </span>
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Admin' 
                    || $_SESSION['user_role'] === 'Main Admin')): ?>
                    <li class="left-menu-item-button-container">
                        <span class="left-menu-item-label">
                            <button class="upload-btn" id="create-issue-button">Create Issue</button>
                        </span>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
                    <!-- Books -->
                    <div class="wide-column-wrap active" id="books-section">
                        <div class="wide-column">
                            <div class="books-rows">
                                <div class="page-block books-block">
                                    <h2>Books 
                                        <?php if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Admin' 
                                        || $_SESSION['user_role'] === 'Main Admin')):?>
                                        <button class="add-button" data-action="add-book">Add Book</button>
                                        <?php endif; ?>
                                    </h2>
                                    <p>Here you can manage book of the library system.</p>
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Book Name</th>
                                                <th>ISBN No.</th>
                                                <th>Category</th>
                                                <th>Author</th>
                                                <th>Library</th>
                                                <th>Copies</th>
                                                <th>Status</th>
                                                <th>Added on</th>
                                                <?php if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Admin' 
                                                || $_SESSION['user_role'] === 'Main Admin')):?>
                                                <th class="admin-only">Action</th>
                                                <?php endif; ?> 
                                            </tr>
                                        </thead>
                                            <tbody>
                                            <?php echo books_table($connection, $books_page, 7); ?>
                                            </tbody>
                                    </table>
                                    <?php 
                                        $total_pages = get_total_pages($connection, 7, 'books');
                                        generate_pagination($books_page, $total_pages, 'books_page', 'books');
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Table Categories -->
                    <div class="wide-column-wrap" id="categories-section">
                        <div class="wide-column">
                            <div class="categories-rows">
                                <div class="page-block categories-block">
                                    <h2>Categories 
                                        <?php if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Admin' 
                                        || $_SESSION['user_role'] === 'Main Admin')):?>
                                        <button class="add-button" data-action="add-category">Add Category</button>
                                        <?php endif; ?>
                                    </h2>
                                    <p>Here you can manage categories of the library system.</p>
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Category Name</th>
                                                <th>Status</th>
                                                <th>Created On</th>
                                                <th>Updated On</th>
                                                <?php if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Admin' 
                                                || $_SESSION['user_role'] === 'Main Admin')):?>
                                                <th class="admin-only">Action</th>
                                                <?php endif; ?> 
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php echo categories_table($connection, $categories_page, 12); ?>
                                        </tbody>
                                    </table>
                                    <?php 
                                        $total_pages = get_total_pages($connection, 12, 'book_categories');
                                        generate_pagination($categories_page, $total_pages, 'categories_page', 'categories');
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Table Authors-->
                    <div class="wide-column-wrap" id="authors-section">
                        <div class="wide-column">
                            <div class="authors-rows">
                                <div class="page-block authors-block">
                                    <h2>Authors 
                                        <?php if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Admin' 
                                        || $_SESSION['user_role'] === 'Main Admin')):?>
                                        <button class="add-button" data-action="add-author">Add Author</button>
                                        <?php endif; ?> 
                                    </h2>
                                    <p>Here you can manage authors of the library system.</p>
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Author Name</th>
                                                <th>Status</th>
                                                <th>Created On</th>
                                                <th>Updated On</th>
                                                <?php if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Admin' 
                                                || $_SESSION['user_role'] === 'Main Admin')):?>
                                                <th class="admin-only">Action</th>
                                                <?php endif; ?> 
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php echo authors_table($connection, $authors_page, 12); ?>
                                        </tbody>
                                    </table>
                                    <?php 
                                        $total_pages = get_total_pages($connection, 12, 'book_authors');
                                        generate_pagination($authors_page, $total_pages, 'authors_page', 'authors');
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Table Libraries-->
                    <div class="wide-column-wrap" id="libraries-section">
                        <div class="wide-column">
                            <div class="libraries-rows">
                                <div class="page-block libraries-block">
                                    <h2>Libraries 
                                        <?php if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Admin' 
                                        || $_SESSION['user_role'] === 'Main Admin')):?>
                                        <button class="add-button" data-action="add-library">Add Library</button>
                                        <?php endif; ?> 
                                    </h2>
                                    <p>Here you can manage libraries of the library system.</p>
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Library Name</th>
                                                <th>Status</th>
                                                <th>Created On</th>
                                                <th>Updated On</th>
                                                <?php if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Admin' 
                                                || $_SESSION['user_role'] === 'Main Admin')):?>
                                                <th class="admin-only">Action</th>
                                                <?php endif; ?> 
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php echo libraries_table($connection, $libraries_page, 12); ?> 
                                        </tbody>
                                    </table>
                                    <?php 
                                    $total_pages = get_total_pages($connection, 12, 'book_libraries');
                                    generate_pagination($libraries_page, $total_pages, 'libraries_page', 'libraries');
                                    ?>
                                </div>
                            </div>  
                        </div>
                    </div>
</div>

    <!-- Window for adding Categories, Authors, Libraries and Books -->
    <div id="add-everything-window" class="window-wrap">
        <div class="window">
            <div class="login-close-btn">
                <i class="ri-close-line"></i>
            </div>
            <div class="content-wrap">
                <div class="content-wrap-second">
                        <div class="window-content">
                            <h2 id="add-item-title">Add Item</h2>
                            <br>

                            <input type="hidden" id="add-item-type" name="item-type">

                            <form action="#">

                                <label for="add-item-name">Name</label>
                                <input type="text" id="add-item-name"
                                placeholder="Write Name" name="add-item-name" 
                                class="login-input"
                                required value>
                                <div class="error" id="name-error"></div><br>

                                <div class="book-avaliable">
                                    Status Available
                                    <div class="add-book-radio">
                                        <input type="radio" id="no" name="status" value="0" class="login-input" required>
                                        <label for="no">No</label><br>
                                        <input type="radio" id="yes" name="status" value="1" class="login-input" required>
                                        <label for="yes">Yes</label><br>
                                    </div>
                                </div>
                                <div class="error" id="status-avaliable-error"></div><br>


                                <div id="add-book-section"> 
                                    <label for="add-isbn-no">ISBN Number</label>
                                    <input type="text" id="add-isbn-no" 
                                    placeholder="Write ISBN no." name="add-isbn-no" 
                                    class="login-input"
                                    required value>
                                <div class="error" id="isbn-number-error"></div><br>

                                    <!-- Author Dropdown --> 
                                    <div class="book-author">
                                        <label for="add-book-author">Author</label>
                                        <div class="add-book-selector">
                                            <select name="add-book-author" id="add-book-author" class="add-book-options">
                                                <option value="" selected disabled>Choose Author</option>
                                                <?php echo author_dropdown($connection); ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="error" id="author-error"></div>
                                    <br>

                                    <div class="book-category">
                                        <label for="add-book-category">Category</label>
                                        <div class="add-book-selector">
                                            <select name="add-book-category" id="add-book-category" class="add-book-options">
                                                <option value="" selected disabled>Choose Category</option>
                                                <?php echo category_dropdown($connection); ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="error" id="category-error"></div>
                                    <br>

                                    <div class="book-library">
                                        <label for="add-book-library">Library</label>
                                        <div class="add-book-selector">
                                            <select name="add-book-library" id="add-book-library" class="add-book-options">
                                                <option  value="" selected disabled>Choose Library</option>
                                                <?php echo library_dropdown($connection); ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="error" id="library-error"></div>
                                    <br>
                                    <label for="add-copies">Number of Copies:</label>
                                    <input type="number" id="add-copies" name="add-copies" min="0" class="login-input" required>
                                    <div class="error" id="copies-error"></div><br>
                                    <br>
                                </div>
                                

                                <button type="submit" id="add-everything-submit" class="default-style-button">Add</button>
                            </form>
                        </div>
                </div>
            </div>
        </div>
    </div>

    <div id="create-issue-window" class="window-wrap">
        <div class="window">
            <div class="login-close-btn">
                <i class="ri-close-line"></i>
            </div>
            <div class="content-wrap">
                <div class="content-wrap-second">
                        <div class="window-content">
                            <h2 id="add-everything-title">Create Issue</h2>
                            <br>
                            <form action="#">

                            <!-- Library Selection -->
                            <div class="book-issue-library">
                                <label for="book-issue-library">Library</label>
                                <div class="add-book-selector">
                                    <select name="book-issue-library" id="book-issue-library" class="add-book-options">
                                        <option value selected>Choose Library</option>
                                        <?php echo create_issue_library_dropdown($connection); ?>
                                    </select>
                                </div>
                            </div>
                            <br>

                                <div class="book-issue-user">
                                    <label for="book-issue-user">User</label>
                                    <div class="add-book-selector">
                                        <select name="book-issue-user" id="book-issue-user" class="add-book-options">
                                            <option value selected>Choose User</option>
                                            <?php echo users_dropdown($connection); ?>
                                        </select>
                                    </div>
                                </div>
                                <br>
                                

                                <div class="book-issue-name">
                                    <label for="book-issue-name">Book</label>
                                    <div class="add-book-selector">
                                        <select name="book-issue-name" id="book-issue-name" class="add-book-options">
                                            <option value selected>Choose Book</option>
                                        </select>
                                    </div>
                                </div>
                                <br>

                                <div class="return-date">
                                    <label for="return-date">Return Date</label>
                                    <input type="date" id="return-date" name="return-date" required>
                                </div>
                                <br>
                                <button type="submit" id="create-issue-submit" class="default-style-button">Create Issue</button>
                            </form>
                        </div>
                </div>
            </div>
        </div>
    </div>

    
    <div id="edit-item-window" class="window-wrap">
        <div class="window">
            <div class="login-close-btn">
                <i class="ri-close-line"></i>
            </div>
            <div class="content-wrap">
                <div class="content-wrap-second">
                    <div class="window-content">
                        <form action="#">
                            <h2 id="edit-item-title">Edit Item</h2>
                            <h3 id="item-name"></h3>
                            <br>

                            <input type="hidden" id="edit-item-id" name="item-id">
                            <input type="hidden" id="edit-item-type" name="item-type">

                            <label for="edit-item-name">Change Name</label>
                            <input type="text" id="edit-item-name"
                            placeholder="Write New Name" name="edit-item-name" 
                            class="login-input">
                            <div class="error" id="edit-name-error"></div><br>

                            <div class="book-avaliable">
                                Change Status
                                <div class="add-book-radio">
                                    <input type="radio" id="edit-no" name="edit-status" value="0" class="login-input" required>
                                    <label for="edit-no">No</label><br>
                                    <input type="radio" id="edit-yes" name="edit-status" value="1" class="login-input" required>
                                    <label for="edit-yes">Yes</label><br>
                                </div>
                            </div>
                            <br>
                            
                            <div id="edit-book-section">
                                <label for="edit-isbn-no">Change ISBN Number</label>
                                <input type="text" id="edit-isbn-no" 
                                name="edit-isbn-no" 
                                class="login-input">
                                <div class="error" id="edit-isbn-error"></div><br>
                                <br>

                                <!-- Author Dropdown --> 
                                <div class="book-author">
                                    <label for="edit-book-author">Change Author</label>
                                    <div class="add-book-selector">
                                        <select name="edit-book-author" id="edit-book-author" class="add-book-options">
                                            <option value="" selected disabled>Choose Author</option>
                                            <?php echo author_dropdown($connection); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="error" id="edit-author-error"></div>
                                <br>

                                <div class="book-category">
                                    <label for="edit-book-category">Change Category</label>
                                    <div class="add-book-selector">
                                        <select name="edit-book-category" id="edit-book-category" class="add-book-options">
                                            <option value="" selected disabled>Choose Category</option>
                                            <?php echo category_dropdown($connection); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="error" id="edit-category-error"></div>
                                <br>

                                <div class="book-library">
                                    <label for="edit-book-library">Change Library</label>
                                    <div class="add-book-selector">
                                        <select name="edit-book-library" id="edit-book-library" class="add-book-options">
                                            <option value="" selected disabled>Choose Library</option>
                                            <?php echo library_dropdown($connection); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="error" id="edit-library-error"></div>
                                <br>

                                <label for="edit-copies">Change Number of Copies:</label>
                                <input type="number" id="edit-copies" name="edit-copies" min="0" class="login-input">
                                <div class="error" id="edit-copies-error"></div>
                                <br>
                            </div>
                            
                            <button type="submit" id="edit-submit-button" class="default-style-button">Save Changes</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="dashboard.js"></script> 

</body>