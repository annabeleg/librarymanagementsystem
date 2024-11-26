/**
 * JavaScript to manage user profile updates, including username, password changes, and profile picture updates.
 * Validates the form data, checks for changes, and provides live feedback on the form fields.
 *
 * @package UserProfileManagement
 * @subpackage ProfileUpdate
 * @author Your Name
 */

const updateProfileForm = document.getElementById('update-profile-form');
const currentPasswordInput = document.getElementById('password');
const newPasswordInput = document.getElementById('new-password');
const confirmNewPasswordInput = document.getElementById('confirm-password');
const usernameInput = document.getElementById('username');
const fileInput = document.getElementById('profile_picture');
const usernameRegex = /^[a-zA-Z0-9_]{3,}$/;
// Capture the original data when the page loads
const originalData = {
	username: usernameInput.value,
	email: document.getElementById('email').value,
	profilePicture: fileInput.files.length > 0 ? fileInput.files[0].name : '',
};


const errors = {
	username: document.getElementById('username-error'),
	currentPassword: document.getElementById('current-password-error'),
	password: document.getElementById('password-error'),
	confirmPassword: document.getElementById('confirm-password-error')
};

/**
 * Event listener to handle form submission.
 * Validates if any form fields have changed and performs validation checks on the username and password.
 *
 * @param {Event} e - The event object triggered by the form submission.
 */
updateProfileForm.addEventListener('submit', function(e) {

	if (!hasFormChanged()) {
		e.preventDefault();
		alert('No changes detected to save.');
		return;
	}

	let valid = true; 
	
	// clear previous errors 
	Object.values(errors).forEach(errorDiv => errorDiv.textContent = '');

	if (!usernameRegex.test(usernameInput.value)) {
		errors.username.textContent = 'Username must be at least 3 characters and contain only letters and numbers, or underscores.';
		usernameInput.classList.add('error-border');
		valid = false; 
	} else {
		usernameInput.classList.remove('error-border');
	}

	if(confirmNewPasswordInput.value || currentPasswordInput.value || newPasswordInput.value){
		
			// validate password 
			if (newPasswordInput.value.length < 6) {
				errors.password.textContent = 'Password must be at least 6 characters.';
				newPasswordInput.classList.add('error-border');
				valid = false;
			} else {
				newPasswordInput.classList.remove('error-border');
			}

			if (newPasswordInput.value !== confirmNewPasswordInput.value) {
				errors.confirmPassword.textContent = 'Passwords do not match.';
				confirmNewPasswordInput.classList.add('error-border');
				valid = false;
			} else {
				confirmNewPasswordInput.classList.remove('error-border');
			}

			if(!currentPasswordInput.value) {
				errors.currentPassword.textContent = 'You should write your current password.';
				currentPasswordInput.classList.add('error-border');
				valid = false;
			} else {
				currentPasswordInput.classList.remove('error-border');
			}

	}
	if (!valid) {
		e.preventDefault();
	}

});

/**
 * Function to check if any changes have been made to the profile form.
 * Compares current form values with the original data to detect any changes.
 *
 * @returns {boolean} - Returns true if there are changes, otherwise false.
 */
function hasFormChanged() {
	const currentData = {
		username: usernameInput.value,
		email: document.getElementById('email').value,
		profilePicture: fileInput.files.length > 0 ? fileInput.files[0].name : '',
	};

	if (
		currentData.username !== originalData.username ||
		currentData.email !== originalData.email ||
		currentData.profilePicture !== originalData.profilePicture
	) {
		return true;
	}

	if (
		currentPasswordInput.value ||
		newPasswordInput.value ||
		confirmNewPasswordInput.value
	) {
		return true;
	}

	return false;
}

/**
 * Event listener for the profile picture file input element.
 * When a user selects a new profile picture, the image is read and previewed in the page without requiring a page reload.
 *
 * @function handleProfilePictureChange
 * @param {Event} event - The event triggered by the 'change' action on the profile picture input field.
 * @fires FileReader.onload - Fires when the image file is successfully read, and the image preview is displayed.
 */
document.getElementById('profile_picture').addEventListener('change', function (event) {
	const file = event.target.files[0];
	if (file) {
			const reader = new FileReader();
			reader.onload = function (e) {
					document.getElementById('profile-pic-preview').src = e.target.result;
			};
			reader.readAsDataURL(file);
	}
});

const notification = document.querySelector('.notification');

if (notification) {
	setTimeout(() => {
		notification.style.display = 'none';
	}, 2000);
}