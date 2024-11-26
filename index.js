/**
 * Script for handling login and registration windows in a Library Management System.
 *
 * Features:
 * - Displays admin or user login windows based on user role or URL parameters.
 * - Toggles between login and registration forms for users.
 * - Validates user registration input fields such as username, email, password, and file upload.
 * - Shows file name when an avatar is selected.
 * - Closes login and registration windows when close buttons are clicked.
 * - Displays a notification message that disappears after a successful registration.
 */

/* ADMIN LOGIN WINDOW */
const adminLoginBtn = document.getElementById("admin-login-btn");
const adminLoginWindow = document.getElementById("admin-login-window"); 

/* USER LOGIN WINDOW */
const userLoginBtn = document.getElementById("user-login-btn");
const userLoginWindow = document.getElementById("user-login-window"); 
const userRegisterLink = document.getElementById("register-link"); 
const userLoginForm = document.getElementById("login-form"); 

/* USER REGISTRATION WINDOW */
const userRegisterWindow = document.getElementById("user-register-window");
const userRegisterForm = document.getElementById("register-form"); 
const userLoginLink = document.getElementById("login-link"); 

/* BOTH LOGIN WINDOW */
const loginCloseButtons = document.querySelectorAll(".login-close-btn");

/* URLS FOR WINDOWS */
const urlParams = new URLSearchParams(window.location.search);
const openParam = urlParams.get('open');

/* ALLOWED USERNAME CHARACTERS */
const usernameRegex = /^[a-zA-Z0-9_]{3,}$/;

/**
 * Event listener for the admin login button.
 * When clicked, this will display the admin login window.
 */
adminLoginBtn.onclick = function () {
	adminLoginWindow.style.display = 'flex';
}

/**
 * Checks if there are URL parameters indicating login errors or incorrect data for the admin or user.
 * If such errors exist, the user login window is displayed with the user login form active, and the register form is hidden.
 */
if (urlParams.has('admin_login_error') || urlParams.has('user_wrong_data')) {
	userLoginWindow.style.display = 'flex';
	userLoginForm.style.display = 'block';
	userRegisterForm.style.display = 'none';
}


/**
 * Event listener for the user login button.
 * When clicked, this will display the user login window and show the user login form, hiding the user registration form.
 */
userLoginBtn.onclick = function () {
	userLoginWindow.style.display = 'flex';
	userLoginForm.style.display = 'block';
	userRegisterForm.style.display = 'none';
}

/**
 * Checks if there are URL parameters indicating errors in user or admin login.
 * If such errors exist (like 'user_login_error', 'wrong_main_admin_data_error', or 'admin_wrong_data_error'),
 * the admin login window is displayed.
 */
if (urlParams.has('user_login_error') || urlParams.has('wrong_main_admin_data_error') ||
	urlParams.has('admin_wrong_data_error') ) {
	adminLoginWindow.style.display = 'flex';
}

/**
 * Event listener for the link to the user registration form.
 * When clicked, it hides the user login form and displays the user registration form in the user login window.
 */
userRegisterLink.onclick = function() {
	userLoginWindow.style.display = 'flex';
	userLoginForm.style.display = 'none';
	userRegisterForm.style.display = 'block';
}

/**
 * Checks if the URL contains a 'register_error' parameter.
 * If such an error exists, it displays the user registration form inside the user login window.
 */
if (urlParams.has('register_error')) {
	userLoginWindow.style.display = 'flex';
	userLoginForm.style.display = 'none';
	userRegisterForm.style.display = 'block';
}

/**
 * Event listener for the link to switch back to the user login form from the registration form.
 * When clicked, it shows the user login form and hides the user registration form.
 */
userLoginLink.onclick = function() {
	userLoginForm.style.display = 'block';
	userRegisterForm.style.display = 'none';
}

/* BOTH LOGIN WINDOWS */ 
loginCloseButtons.forEach(button => {
	button.onclick = function() {
		adminLoginWindow.style.display = 'none';
		userLoginWindow.style.display = 'none';
		userRegisterWindow.style.display = 'none';
	}
});


/* REGISTER WINDOW */
const passwordInput = document.getElementById('password');
const usernameInput = document.getElementById('username');
const confirmPasswordInput = document.getElementById('confirm-password');
const emailInput = document.getElementById('email');
const registerForm = document.getElementById('register-form');

const errors = {
	email: document.getElementById('email-error'),
	username: document.getElementById('username-error'),
	password: document.getElementById('password-error'),
	confirmPassword: document.getElementById('confirm-password-error'),
	file: document.getElementById('file-error')
};


/**
 * Event listener for the change event on the avatar file input field.
 * This function updates the display of the selected file's name when a user selects a file (avatar image) to upload.
 *
 * @param {Event} event - The event object for the file input change event.
 */
document.getElementById('avatar').addEventListener('change', function(event) {
	var fileName = event.target.files[0]?.name;  
	if (fileName) {
			document.getElementById('file-name').textContent = fileName; 
	} else {
			document.getElementById('file-name').textContent = ''; 
	}
});

/**
 * Handles the form submission event for the registration form, performing validation on the input fields.
 * If any of the input fields do not meet the validation criteria, error messages are displayed and the form submission is prevented.
 *
 * Error messages are displayed next to the relevant input fields, and the fields with invalid input are highlighted with a red border.
 * The form submission is prevented if any validation errors are detected.
 *
 * @param {Event} e - The event object for the form submission.
 */
registerForm.addEventListener('submit', function(e) {
	let valid = true; 
	
	// clear previous errors 
	Object.values(errors).forEach(errorDiv => errorDiv.textContent = '');

	// validate username 
	if (!usernameRegex.test(usernameInput.value)) {
		errors.username.textContent = 'Username must be at least 3 characters and contain only letters and numbers, or underscores.';
		usernameInput.classList.add('error-border');
		valid = false; 
	} else {
		usernameInput.classList.remove('error-border');
	}

	// validate email 
	if(!emailInput.value.includes('@')) {
		errors.email.textContent = 'Invalid email format.';
		emailInput.classList.add('error-border');
		valid = false;
		console.log(valid);
	} else {
		emailInput.classList.remove('error-border');
	}

	// validate password 
	if (passwordInput.value.length < 6) {
		errors.password.textContent = 'Password must be at least 6 characters.';
		passwordInput.classList.add('error-border');
		valid = false;
	} else {
		passwordInput.classList.remove('error-border');
	}

	if (passwordInput.value !== confirmPasswordInput.value) {
		errors.confirmPassword.textContent = 'Passwords do not match.';
		confirmPasswordInput.classList.add('error-border');
		valid = false;
	} else {
		confirmPasswordInput.classList.remove('error-border');
	}
	
	if (!valid) {
		e.preventDefault();
	}
});

// Notification dissapearing when registration was sucessfull 
const notification = document.querySelector('.notification');

if (notification) {
	setTimeout(() => {
		notification.style.display = 'none';
	}, 2000);
}
