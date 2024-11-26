<?php
/**
 * Page for handling user and admin login and registration processes in the Library Management System.
 *
 * This PHP page displays login and registration windows for both users and admins. 
 * It also handles the display of error messages related to login and registration failures, 
 * as well as the success notification for successful registration.
 * 
 * URL Parameters Handled:
 * - 'success': Indicates successful registration.
 * - 'login_errors': Displays errors related to login failures.
 * - 'form_errors': Displays errors related to registration form submission.
 * 
 */
include 'header.php';

	// registration was succesfull 
	if (isset($_GET['success']) && $_GET['success'] == '1') {
    echo '<div class="notification success">Registration successful! Welcome.</div>';
	}

	// Display login form error messages if they exist
	$loginErrors = isset($_SESSION['login_errors']) ? $_SESSION['login_errors'] : [];
	$loginData = isset($_SESSION['login_data']) ? $_SESSION['login_data'] : ['email' => '', 'username' => ''];

	// Display registration form errors 
	$formErrors = isset($_SESSION['form_errors']) ? $_SESSION['form_errors'] : [];
	$formData = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : ['email' => '', 'username' => ''];
?>

<body>
<div class="hero">
			<div class="hero_content">
				<h2>Library Management</h2>
				<h1>SYSTEM</h1>
			</div>
			
			<div class="login_buttons">
				<button class="login-btn" id="user-login-btn">Log-In as User</button>
				<button class="login-btn" id="admin-login-btn">Log-In as Admin</button>
			</div>
			
</div>


<!-- Login Window For Admin -->
<div class="window-wrap" id="admin-login-window">
		<div class="window">
			<div class="login-close-btn">
				<i class="ri-close-line"></i>
			</div>
			<div class="content-wrap">
				<div class="content-wrap-second">
					<div class="window-content">

						<h2>Admin Login</h2><br>
						
						<div class="error">
								<?php echo isset($loginErrors['user_login_error']) ? $loginErrors['user_login_error'] : ''; ?>
								<?php echo isset($loginErrors['wrong_main_admin_data_error']) 
								? $loginErrors['wrong_main_admin_data_error'] : ''; ?>
								<?php echo isset($loginErrors['admin_wrong_data_error']) 
								? $loginErrors['admin_wrong_data_error'] : ''; ?>
						</div><br>

						<form action="login.php" method="post" novalidate>
							<label for="email">Admin E-mail</label>
							<input type="text" 
							placeholder="Write E-mail" name="email" 
							class="login-input"
							required value="<?php echo htmlspecialchars($loginData['email']); ?>"><br>
							<label for="username">Admin Username</label>
							<input type="text"
							placeholder="Write Username" name="username" 
							class="login-input"
							required><br>
							<label for="password">Password</label>
							<input type="password" placeholder="Password" name="password" 
							class="login-input <?php echo isset($loginErrors['wrong_main_admin_data_error']) ? 'error-border' : ''; ?>"
							required value><br>
							<input type="hidden" name="is_admin" value="1">
							<button type="submit" class="default-style-button">Log In</button>
						</form>
					</div>
				</div>
			</div>
		</div>
</div> 

	<!-- Login Window For User -->
<div class="window-wrap" id="user-login-window">
		<div class="window">
			<div class="login-close-btn">
				<i class="ri-close-line"></i>
			</div>
			<div class="content-wrap" id="user-login-form">
				<div class="content-wrap-second">
					<div class="window-content">
						
						<!-- Default: Login Form -->
						<form  id="login-form" action="login.php" method="post">

							<h2>User Login</h2><br>

							<!-- Error message display -->
							<div class="error">
								<?php echo isset($loginErrors['admin_login_error']) ? $loginErrors['admin_login_error'] : ''; ?>
								<?php echo isset($loginErrors['user_wrong_data_error']) ? 
								$loginErrors['user_wrong_data_error'] : ''; ?>
							</div><br>

							<label for="email">User E-mail</label>
							<input type="text" 
							placeholder="Write E-mail" name="email" 
							class="login-input"
							required value="<?php echo htmlspecialchars($loginData['email']); ?>"><br>

							<label for="password">Password</label>
							<input type="password"  placeholder="Password" name="password" 
							class="login-input"
							required value><br>

							<button type="submit"  class="default-style-button">Log In</button>

							<button type="button" class="register-button" id="register-link">
								<span class="background-overlay"></span>
								Don't have an account? Register
							</button>
						</form>

						<!-- Registration Form -->
						<form action="register.php" method="post" enctype="multipart/form-data" id="register-form" novalidate>

							<h2>User Registration</h2>
							<br>

							<label for="email">E-mail <span class="required"></span></label>
							<input type="text" 
							placeholder="Write E-mail" name="email" 
							class="login-input 
							<?php echo isset($formErrors['email']) ? 'error-border' : ''; ?>
							register-error"
							id="email"
							required
    					value="<?php echo htmlspecialchars($formData['email']); ?>">
							<div class="error" id="email-error">
								<?php echo isset($formErrors['email']) ? $formErrors['email'] : ''; ?>
							</div>
							<br>

							<label for="username">Username <span class="required"></span></label>
							<input type="text" 
							placeholder="Write Username" name="username" 
							id='username'
							class="login-input
							<?php echo isset($formErrors['username']) ? 'error-border' : ''; ?>" 
							required
							value="<?php echo htmlspecialchars($formData['username']); ?>">
							<div class="error" id="username-error"><?php echo isset($formErrors['username']) ? 
							$formErrors['username'] : ''; ?>
							</div><br>

							<label for="password">Password <span class="required"></span></label>
							<input type="password" placeholder="Password" name="password" 
							class="login-input" id='password' required>
							<div class="error" id="password-error"></div><br>

							<label for="confirm-password">Write password once again <span class="required"></span></label>
							<input type="password" id="confirm-password" placeholder="Confirm Password" 
							name="confirm-password" class="login-input" required>
							<div class="error" id="confirm-password-error"></div><br>

							<label for="avatar">Choose Avatar</label>
							<div class="custom-file-input">
								<input type="file" id="avatar" name="avatar">
								<label for="avatar" class="file-label">Choose File</label>
								<span id="file-name"></span>
							</div>
							<div class="error" id="file-error"> <?php echo isset($formErrors['avatar']) ?
							$formErrors['avatar'] : ''; ?> </div>

							<button type="submit" id="submit-register-button" class="default-style-button">Register</button>

							<button type="button" class="register-button" id="login-link">
								<span class="background-overlay"></span>
								Already have account? Log in
							</button>
						</form>

					</div>
				</div>
			</div>
		</div>
</div> 

<script src="index.js">
</script>
<script>
		
</script>

</body>