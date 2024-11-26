<?php
session_start();
/**
 * The main template for the Library Management System navigation bar.
 *
 * This file renders the HTML structure for the website's navigation, including 
 * dynamic links based on the user's session role. It provides different menu 
 * options for regular users and admin users, such as dashboard, issues, users, 
 * statistics, profile, and logout.
 *
 * @session user_role The role of the currently logged-in user (e.g., Admin, Main Admin).
 */
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet"/>
	<link rel="stylesheet" href="styles.css">
	<title>Library Management System</title>
</head>
<body>
	<header>
		<nav id="main-nav">
			<?php if (isset($_SESSION['user_role'])): ?>
			<div class="nav_logo">Library Management System</div>
			<ul class="nav_links">
          <li class="link"><a href="dashboard.php">Dashboard</a></li>
          <?php if ($_SESSION['user_role'] === 'Admin' || $_SESSION['user_role'] === 'Main Admin'): ?>
          	<li class="link"><a href="issues.php">Issues</a></li>
          	<li class="link"><a href="users.php">Users</a></li>
          <?php endif; ?>
          <li class="link"><a href="statistics.php">Statistics</a></li>
          <?php if (!($_SESSION['user_role'] === 'Main Admin')): ?>
              <li class="link"><a href="my_issues.php">MyIssues</a></li>
          <?php endif; ?>
					<li class="link"><a href="profile.php">Profile</a></li>
					<?php if (isset($_SESSION['user_role'])): ?>
                <li class="link"><a href="logout.php">LogOut</a></li>
          <?php endif; ?>
        </ul>
				<?php endif; ?>
		</nav>
	</header>

	
</body>
</html>