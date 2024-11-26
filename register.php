<?php
/**
 * Handles user registration by validating the provided data, sanitizing inputs, and inserting a new user into the database.
 * 
 * This script processes the registration form, validates the email, username, password, and avatar file. It ensures the uniqueness of the email and username, hashes the password, and stores the new user information into the database. If any errors occur, they are stored in session variables for display on the registration page.
 * 
 */
session_start();
ob_start();
require 'database_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

	$_SESSION['form_data'] = $_POST; 
	$_SESSION['form_errors'] = [];
	$errors = [];
	$valid = true; 

	// validate and sanitize email 
	if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
		$error['email'] = 'Invalid email format!';
		$valid = false; 
	} else {
		$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
	}

	// validate username 
	if(empty($_POST['username']) || strlen($_POST['username']) < 3) {
		$errors['username'] = 'Username must be at least 3 characters.';
		$valid = false; 
	} else {
		$username = htmlspecialchars($_POST['username'], ENT_QUOTES, 'UTF-8');
	}

	// validate password and hash it 
	if(empty($_POST['password']) || strlen($_POST['password']) < 6) {
		$errors['password'] = 'Password must be at least 6 characters.';
		$valid = false; 
	} else {
		$password = password_hash($_POST['password'], PASSWORD_BCRYPT); 
	}

	// check password confirmation 
	if ($_POST['password'] !== $_POST['confirm-password']) {
		$errors['confirm-password'] = 'Passwords do not match.';
		$valid = false; 
	}

	// handle file upload (avatar)
	$avatarPath = '';
	if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
		if ($_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
			$fileType = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
			$allowedTypes = ['jpg', 'jpeg', 'png'];

			if (in_array(strtolower($fileType), $allowedTypes)) {
				$avatarPath = 'uploads/' . uniqid() . '.' . $fileType;
				move_uploaded_file($_FILES['avatar']['tmp_name'], $avatarPath);
			} else {
				$errors['avatar'] = 'Invalid file type. Only JPG, JPEG, and PNG allowed.';
				$valid = false;
			}
		} else {
			$errors['avatar'] = 'File upload error. Please try again.';
			$valid = false;
		}
	}

	if($valid) {
		// check for existing email or username 
		$checkStmt = $connection->prepare('SELECT * FROM user WHERE user_email_address = ? OR user_name = ?');
		$checkStmt->bind_param('ss', $email, $username);
		$checkStmt->execute();
		$checkResult = $checkStmt->get_result();

		if ($checkResult->num_rows > 0) {
			$existingUser = $checkResult->fetch_assoc();
			
			if ($existingUser['user_email_address'] === $email) {
				$errors['email'] = 'This email is already registered.';
			}
			
			if ($existingUser['user_name'] === $username) {
				$errors['username'] = 'This username is already taken.';
			}
			
			$valid = false;
		}

		$checkStmt->close();
	}

	if($valid) {
		$userRole = 'User';
		$stmt = $connection->prepare('INSERT INTO user (user_email_address, user_name, 
		user_password, user_profile_pic, user_role) 
		VALUES (?, ?, ?, ?, ?)');
		$stmt->bind_param('sssss', $email, $username, $password, $avatarPath, $userRole);

		if ($stmt->execute()) {
			$userId = $connection->insert_id;

			$stmt = $connection->prepare('SELECT * FROM user WHERE user_id = ?');
			$stmt->bind_param('i', $userId);
			$stmt->execute();
			$result = $stmt->get_result();
			$user = $result->fetch_assoc();

			$_SESSION['user_id'] = $user['user_id'];
			$_SESSION['user_name'] = $user['user_name'];
			$_SESSION['user_role'] = $user['user_role'];

			unset($_SESSION['form_data']);
    	unset($_SESSION['form_errors']);
			header('Location: dashboard.php');
			exit;
		} else {
			$errors['general'] = 'Registration failed. Please try again.';
		}
	}

	$_SESSION['form_errors'] = $errors;
	$connection->close();
	header('Location: index.php?register_error=1');
	exit;
}
ob_end_flush();
?>
