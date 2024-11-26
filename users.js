var makeAdminButton = document.querySelectorAll('.make-admin-btn');

/**
 * Iterate over all elements with the `.make-admin-btn` class and attach a click event listener.
 * 
 * After the request:
 * - If successful, the button is hidden, and a success message is displayed.
 * - The user's role in the table is updated to "Admin".
 * - If an error occurs, an alert is shown to the user.
 */
makeAdminButton.forEach(button => {
	button.addEventListener('click', function() {
		let userId = this.closest('tr').querySelector('[data-user-id]').dataset.userId;
		console.log(userId);

		if (confirm("Are you sure this user should be an admin?")) {
			fetch('functions.php', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/x-www-form-urlencoded',
				},
				body: `action=changeUserRole&user_id=${userId}`
			})
			.then(response => response.json())
			.then(data => {
				if (data.success) {
					this.style.display = 'none';
					let successMessage = document.createElement('span');
					successMessage.textContent = "This user is already an admin";
					this.closest('td').appendChild(successMessage);
					let roleCell = this.closest('tr').querySelector('td:nth-child(4)'); 
          roleCell.textContent = 'Admin'; 
				} else {
					alert('An error occurred. Please try again.');
				}
			})
			.catch(error => {
				alert('There was a problem with the request.');
				console.error(error);
			});
		}
	});
});