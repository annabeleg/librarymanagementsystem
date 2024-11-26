<?php 
/**
 * Handles the profile update for a logged-in user.
 * 
 * This script allows users to update their username, email, password, and profile picture.
 * It processes the form data, validates it, handles file uploads, and updates the user's information in the database.
 * It also handles error reporting and success messages through session variables.
 * 
 */
session_start();
ob_start();
require 'database_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

	$userId = $_SESSION['user_id'];
	$newUsername = $_POST['username'];
	$newEmail = $_POST['email'];
	$currentPassword = $_POST['password'];
	$newPassword = $_POST['new-password'];
	$confirmPassword = $_POST['confirm-password'];
	$currentPicture = $_POST['current_picture'] ?? '';

	$_SESSION['form_data'] = $_POST; 
	$errors = [];

	$valid = true; 

	if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] !== UPLOAD_ERR_NO_FILE) {
		var_dump($_FILES['profile_picture']);
		if ($_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
				$fileType = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
				$allowedTypes = ['jpg', 'jpeg', 'png'];

				if (in_array(strtolower($fileType), $allowedTypes)) {
						$avatarPath = 'uploads/' . uniqid() . '.' . $fileType;
						if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $avatarPath)) {
								$stmt = $connection->prepare('UPDATE user SET user_profile_pic = ? WHERE user_id = ?');
								$stmt->bind_param('si', $avatarPath, $userId);
								if (!$stmt->execute()) {
										$errors['profile_picture'] = 'Error updating profile picture in database.';
										$valid = false;
								}
								$stmt->close();
								$_SESSION['avatar_change_success'] = 'Profile pic has been changed successfully.';
								unset($_SESSION['form_data']); 
								unset($_SESSION['form_errors']);
								$_SESSION['form_submitted'] = true; 
								header('Location: profile.php?success=1');
								exit; 
						} else {
								$errors['profile_picture'] = 'Failed to move the uploaded file.';
								$valid = false;
						}
				} else {
						$errors['profile_picture'] = 'Invalid file type. Only JPG, JPEG, and PNG allowed.';
						$valid = false;
				}
		} else {
				$errors['profile_picture'] = 'Error uploading file. Please try again.';
				$valid = false;
		}
}

	
	if (!empty($newUsername)) {
		if (!preg_match('/^[a-zA-Z0-9_]{3,}$/', $newUsername)) {
			$errors['username'] = 'Username must be at least 3 characters and contain only letters, numbers, or underscores.';
			$valid = false;
		} 
	}

	if ($valid) {
		$stmt = $connection->prepare('SELECT user_id FROM user WHERE user_name = ? AND user_id != ?');
		$stmt->bind_param('si', $newUsername, $userId);
		$stmt->execute();
		$result = $stmt->get_result();

		if ($result->num_rows > 0) {
			$errors['username'] = 'This username is already taken. Please choose a different one.';
			$valid = false;
		}

		$stmt->close();
	}

	if (!empty($newPassword) || !empty($confirmPassword) || !empty($currentPassword)) {
		if (empty($newPassword) || strlen($newPassword) < 6) {
			$errors['password'] = 'Password must be at least 6 characters.';
			$valid = false; 
		}

		if ($newPassword !== $confirmPassword) {
			$errors['confirm-password'] = 'Passwords do not match.';
			$valid = false; 
		}

		if ($valid) { 
			$stmt = $connection->prepare('SELECT user_password FROM user WHERE user_id = ?');
			$stmt->bind_param('i', $userId);
			$stmt->execute();
			$result = $stmt->get_result();

			if ($result->num_rows > 0) {
				$userData = $result->fetch_assoc();
				if (!password_verify($currentPassword, $userData['user_password'])) {
					$errors['password'] = 'Your current password is not correct';
					$valid = false;
				}	
			}
			$stmt->close();
		}
	}

	if (!$valid) {
		$_SESSION['form_data'] = $_POST;
		$_SESSION['form_errors'] = $errors;
		$_SESSION['form_submitted'] = true;
		header('Location: profile.php');
		exit;
	}

	if ($valid) {
		if (!empty($newPassword)) {
			$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
			$stmt = $connection->prepare('UPDATE user SET user_name = ?, user_password = ? WHERE user_id = ?');
			$stmt->bind_param('ssi', $newUsername, $hashedPassword, $userId);
		} else {
			$stmt = $connection->prepare('UPDATE user SET user_name = ? WHERE user_id = ?');
			$stmt->bind_param('si', $newUsername, $userId);
		}

		if ($stmt->execute()) {
			$_SESSION['change_success'] = 'Changed successfully';
			unset($_SESSION['form_data']); 
			unset($_SESSION['form_errors']);
			$_SESSION['form_submitted'] = true; 
			header('Location: profile.php?success=1');
			exit;
		} 
	}

	$connection->close();
	header('Location: profile.php');
	exit;
}
ob_end_flush();
?>