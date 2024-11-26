<?php 
	include 'header.php';
	include 'database_connection.php';
	include 'functions.php';
?>

<body>
	<div class="page-layout">
		<div class="wide-column-wrap active issues-section">
			<div class="wide-column">
					<div class="issues-rows">
							<div class="page-block issues-block">
									<p>Here you can manage issues of the library system.</p>
									<table class="table">
											<thead>
													<tr>
															<th>User</th>
															<th>Library</th>
															<th>Borrowed book</th>
															<th>Issue Created</th>
															<th>Return Date</th>
															<th>Status</th>
															<th class="admin-only">Action</th>
													</tr>
											</thead>
											<tbody>
												<?php 
													$issues_page = isset($_GET['page']) ? (int)$_GET['page']:1; 
													$items_per_page = 20; 
													echo issues_table($connection, $issues_page, $items_per_page); 
												?>
											</tbody>
									</table>
									<?php 
										$total_pages = get_total_pages($connection, $items_per_page, 'book_issues');
										generate_pagination_without_sections($issues_page, $total_pages);
									?>
							</div>
					</div>
			</div>
		</div>
	</div>
	<script src="issues.js"></script> 
</body>