/**
 * Adds an event listener to each close-issue button.
 * When the button is clicked, it triggers the process of closing the book issue (marking the book as returned).
 * The action is confirmed by the user, and a request is sent to the server to update the book's issue status.
 */

var closeIssueButton = document.querySelectorAll('.close-issue-btn');

closeIssueButton.forEach(button => {
	button.addEventListener('click', function() {
		let issueId = this.closest('tr').querySelector('.issue-id').value;
		let bookId = this.closest('tr').querySelector('[data-book-id]').dataset.bookId;

		if (confirm("Are you sure the user gave the book back and you want to close the issue?")) {
			fetch('functions.php', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/x-www-form-urlencoded',
				},
				body: `action=closeIssue&issue_id=${issueId}&book_id=${bookId}`
			})
			.then(response => response.json())
			.then(data => {
				if (data.success) {
					this.style.display = 'none';
					let successMessage = document.createElement('span');
					successMessage.textContent = "The book was returned";
					this.closest('td').appendChild(successMessage);
					let roleCell = this.closest('tr').querySelector('td:nth-child(6)'); 
          roleCell.textContent = 'Returned'; 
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