<?php 
	/**
	 * Handles displaying the list of users and pagination.
	 */
	include 'header.php';
	include 'database_connection.php';
	include 'functions.php';
?>

<body>
	<div class="page-layout">
		<!-- Users -->
		<div class="wide-column-wrap active" id="users-section">
			<div class="wide-column">
					<div class="users-rows">
							<div class="page-block users-block">
									<p>Here you can manage users of the library system.</p>
									<table class="table">
											<thead>
													<tr>
															<th>Username</th>
															<th>Profilepic</th>
															<th>Email</th>
															<th>Role</th>
															<th>Created on</th>
															<th class="admin-only">Action</th>
													</tr>
											</thead>
											<tbody>
												<?php 
													$user_page = isset($_GET['page']) ? (int)$_GET['page']:1; 
													$items_per_page = 10;
													echo users_table($connection, $user_page, $items_per_page); 
												?>
											</tbody>
									</table>
									<?php 
										$total_pages = get_total_pages($connection, $items_per_page, 'user');
										generate_pagination_without_sections($user_page, $total_pages);
									?>
							</div>
					</div>
			</div>
		</div>
	</div>
	<script src="users.js"></script>
</body>