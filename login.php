<?php
session_start();
ob_start();
require 'database_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

	$_SESSION['login_data'] = $_POST;
	$email = $_POST['email'];
  $password = $_POST['password'];
  $isAdminLogin = isset($_POST['is_admin']) && $_POST['is_admin'] === '1';
	$_SESSION['login_errors'] = [];
	$errors = [];

	// If it's an admin login, check the main admin table first
	if ($isAdminLogin) {
		$username = $_POST['username'];
		$stmt = $connection->prepare('SELECT * FROM admin WHERE admin_email = ? AND admin_username = ?');
		$stmt->bind_param('ss', $email, $username);
		$stmt->execute();
		$result = $stmt->get_result();
		$mainAdmin = $result->fetch_assoc();

		if ($mainAdmin) {
				if (password_verify($password, $mainAdmin['admin_password'])) {
						$_SESSION['admin_id'] = $mainAdmin['admin_id'];
						$_SESSION['admin_name'] = $mainAdmin['admin_name'];
						$_SESSION['user_role'] = 'Main Admin';	
						$_SESSION['is_main_admin'] = true; 
						unset($_SESSION['login_errors']);
						unset($_SESSION['login_data']);
						$connection->close();
						header('Location: dashboard.php');
						exit;
				} else {
						$errors['wrong_main_admin_data_error'] = 'Invalid MAIN ADMIN password.';
						$_SESSION['login_errors'] = $errors;

						$connection->close();
						header('Location: index.php?wrong_main_admin_data_error=1');
						exit;
				}
		} else {
			$stmt = $connection->prepare('SELECT * FROM user WHERE user_email_address = ? AND user_name = ?');
			$stmt->bind_param('ss', $email, $username);
			$stmt->execute();
			$result = $stmt->get_result();
			$user = $result->fetch_assoc();

			if ($user) {
			if($user['user_role'] !== 'Admin'){
				$errors['user_login_error'] = 'You are not an admin. Log In as User.';
				$_SESSION['login_errors'] = $errors;

				$connection->close();
				header('Location: index.php?user_login_error=1');
				exit;
			} else {
				if ($user && password_verify($password, $user['user_password'])) {
					$_SESSION['user_id'] = $user['user_id'];
					$_SESSION['user_name'] = $user['user_name'];
					$_SESSION['user_role'] = $user['user_role'];

					$connection->close();
					header('Location: dashboard.php');
					exit;
				} else {
					$errors['admin_wrong_data_error'] = 'Invalid admin email, username, or password.';
					$_SESSION['login_errors'] = $errors;

					$connection->close();
					header('Location: index.php?admin_wrong_data_error=1');
					exit;
				}
				}
			} else {
				// User not found
				$errors['admin_wrong_data_error'] = 'Invalid admin email, username, or password.';
				$_SESSION['login_errors'] = $errors;
				$connection->close();
				header('Location: index.php?admin_wrong_data_error=1');
				exit;
			}
		}
	} else {
		$stmt = $connection->prepare('SELECT * FROM user WHERE user_email_address = ?');
		$stmt->bind_param('s', $email);
		$stmt->execute();
		$result = $stmt->get_result();
		$user = $result->fetch_assoc();
		if ($user['user_role'] == 'Admin'){
			$errors['admin_login_error'] = 'You are not an usual user. Log In as Admin.';
			$_SESSION['login_errors'] = $errors;
			header('Location: index.php?admin_login_error=1');
			exit;
		} elseif ($email=='main_admin@gmail.com'){
			$errors['admin_login_error'] = 'You are MAIN ADMIN. PLEASE LOG IN AS ADMIN.';
			$_SESSION['login_errors'] = $errors;
			header('Location: index.php?admin_login_error=1');
		} else {
			if ($user && password_verify($password, $user['user_password'])) {
				$_SESSION['user_id'] = $user['user_id'];
				$_SESSION['user_name'] = $user['user_name'];
				$_SESSION['user_role'] = $user['user_role'];
				unset($_SESSION['login_errors']);
				unset($_SESSION['login_data']);
				header('Location: dashboard.php');
				exit;
			} else {
				$errors['user_wrong_data_error'] = 'Invalid user email or password.';
				$_SESSION['login_errors'] = $errors;

				$connection->close();
				header('Location: index.php?user_wrong_data=1');	
				exit;
			}
		}
	} 
	$connection->close();
	exit;
}
?>