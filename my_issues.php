<?php 
	/**
	 * This page displays the list of issues (books borrowed) for the logged-in user.
	 * It includes functionality to display user-specific issues, pagination, and relevant details about each issue.
	 * The user ID is retrieved from the session and is used to fetch issues that belong to the logged-in user.
	 * 
	 */
	include 'header.php';
	include 'database_connection.php';
	include 'functions.php';
	$userId = $_SESSION['user_id'];
?>

<body>
	<div class="page-layout">
		<div class="wide-column-wrap active issues-section">
			<div class="wide-column">
					<div class="issues-rows">
							<div class="page-block issues-block">
									<p>Here you can see all of your issues.</p>
									<table class="table">
											<thead>
													<tr>
															<th>Library</th>
															<th>Borrowed book</th>
															<th>Issue Created</th>
															<th>Return Date</th>
															<th>Status</th>
															<th>Remaining</th>
													</tr>
											</thead>
											<tbody>
												<?php 
												$my_issues_page = isset($_GET['page']) ? (int)$_GET['page']:1; 
												$items_per_page = 20; 
												echo my_issues_table($connection, $userId, $my_issues_page, $items_per_page); 
												?>
											</tbody>
									</table>
									<?php 
										$total_pages = get_total_pages($connection, $items_per_page, 'book_issues', $userId);
										generate_pagination_without_sections($my_issues_page, $total_pages);
									?>
							</div>
					</div>
			</div>
		</div>
	</div>
	<script src="issues.js"></script> 
</body>