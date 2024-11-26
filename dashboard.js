//variables 

/**
 * JavaScript file for managing a library dashboard.
 * This script handles UI interactions, such as opening modals, fetching data, 
 * and processing form submissions for book issues, editing, and adding items.
 */

/* WINDOW FOR ITEM EDITING */
const editItemWindow = document.getElementById("edit-item-window"); 
const editBookFields = document.getElementById("edit-book-section");

/* WINDOW FOR ADDING NOT BOOKS */
const addEverythingWindow = document.getElementById("add-everything-window");
const addItemSubmitButton = document.getElementById('add-everything-submit');

/* WINDOW FOR ADDING BOOKS */
const addBookFields = document.getElementById("add-book-section");

/* BUTTONS FOR ADDING ISSUE */
const createIssueWindowButton = document.querySelector('.upload-btn');
const createIssueWindow = document.getElementById("create-issue-window");

// Selecting dropdown elements
const libraryDropdown = document.getElementById('book-issue-library');
const bookDropdown = document.getElementById('book-issue-name');
const bookSection = document.querySelector('.book-issue-name');

/* BUTTONS FOR EDITING NOT BOOKS */
const editButtons = document.querySelectorAll('[data-action^="edit"]');

/* FOR CLOSING WINDOWS */
const loginCloseButtons = document.querySelectorAll(".login-close-btn");

/* FOR DELETING ITEM */
const deleteButtons = document.querySelectorAll('.delete-btn');

/**
 * Add Event Listeners to sections in the sidebar to highlight the active section.
 * The section is determined by the URL parameter `section`.
 */
const urlParams = new URLSearchParams(window.location.search);
const activeSection = urlParams.get('section') || 'books'; 

document.querySelectorAll('.wide-column-wrap').forEach(section => {
		section.classList.remove('active');
}); 

const activeElement = document.getElementById(`${activeSection}-section`);
if (activeElement) {
		activeElement.classList.add('active');
}
	
/* CREATE ISSUE WINDOW */
createIssueWindowButton.onclick = function() {
	createIssueWindow.style.display = 'flex';
}

/**
 * Event listener for changes in the library dropdown.
 * Fetches books based on the selected library and populates the book dropdown.
 */
libraryDropdown.addEventListener('change', function() {
	const selectedLibraryId = libraryDropdown.value;
	console.log(selectedLibraryId);
	if (selectedLibraryId) {
			bookSection.style.display = 'block';

			fetch(`functions.php?library_id=${selectedLibraryId}`)
            .then(response => response.json())
            .then(data => {
                bookDropdown.innerHTML = '<option value selected>Choose Book</option>';
                
                data.books.forEach(book => {
                    const option = document.createElement("option");
                    option.value = book.id;
                    option.textContent = book.name;
                    bookDropdown.appendChild(option);
                });
            })
            .catch(error => console.error('Error fetching books:', error));
	} else {
			bookSection.style.display = 'none';
			bookDropdown.innerHTML = '<option value selected>Choose Book</option>';
	}
});

/* CLOSE WINDOW BUTTON */
loginCloseButtons.forEach(button => {
	button.onclick = function() {
		addEverythingWindow.style.display = 'none';
		createIssueWindow.style.display = 'none';
		editItemWindow.style.display = 'none';
	}
});

/**
 * Event listener for form submission in the create issue window.
 * Sends form data to the server to create a new book issue.
 * 
 * @param {Event} event - The form submission event.
 */
createIssueWindow.addEventListener('submit', function(event) {
	event.preventDefault(); 

	const libraryId = document.getElementById('book-issue-library').value;
	const userId = document.getElementById('book-issue-user').value;
	const bookId = document.getElementById('book-issue-name').value;
	const returnDate = document.getElementById('return-date').value;

	const formData = {
		library: libraryId, 
		user: userId, 
		book: bookId, 
		return: returnDate
	};

	fetch('create_issue.php', {
		method: 'POST',
		headers: {
				'Content-Type': 'application/json'
		},
		body: JSON.stringify(formData)
	})
		.then(response => response.json())
		.then(data => {
			if (data.success) {
					alert('Issue created successfully!');
			} else {
					alert('Failed to create issue: ' + data.message);
			}
		})
		.catch(error => console.error('Error creating issue:', error));

});

/**
 * Event listeners for buttons to open the add item window for different item types.
 */
document.querySelector('[data-action="add-category"]').addEventListener('click', function() {
	openAddWindow('Add Category', 'Add Category', 'category');
});

document.querySelector('[data-action="add-author"]').addEventListener('click', function() {
	openAddWindow('Add Author', 'Add Author', 'author');
});

document.querySelector('[data-action="add-library"]').addEventListener('click', function() {
	openAddWindow('Add Library', 'Add Library', 'library');
});

document.querySelector('[data-action="add-book"]').addEventListener('click', function() {
	openAddWindow('Add Book', 'Add Book', 'book');
});

/**
 * Opens the add item window with the specified title, submit button text, and item type.
 * Adjusts the visibility of fields based on the item type.
 * 
 * @param {string} title - The title to display in the add item window.
 * @param {string} submitText - The text for the submit button.
 * @param {string} itemType - The type of item to be added (e.g., 'book', 'author').
 */
function openAddWindow(title, submitText, itemType) {
	document.getElementById('add-item-title').innerText = title; 
	document.getElementById('add-item-type').value = itemType;
	console.log(itemType); //debugging 
	addItemSubmitButton.innerText = submitText;

	if (itemType === 'book') {
			addBookFields.style.display = 'block';  
	} else {
			addBookFields.style.display = 'none';   
	}
	addEverythingWindow.style.display = 'flex';
}

/* CORRECT VALIDATION FOR ADDING/EDITING*/
const namePattern = /^[A-Za-z\s]+$/;
const isbnPattern = /^[0-9-]+$/;

const errors = {
	status: document.getElementById('status-avaliable-error'),
	name: document.getElementById('name-error'),
	isbn: document.getElementById('isbn-number-error'),
	copies: document.getElementById('copies-error'),
	author: document.getElementById('author-error'),
  category: document.getElementById('category-error'),
  library: document.getElementById('library-error')
};

const nameInput = document.getElementById('add-item-name');
const isbnInput = document.getElementById('add-isbn-no');
const copiesInput = document.getElementById('add-copies');

/**
 * Event listener for handling form submission when adding an item.
 * Validates form data and sends a POST request to add the item.
 * 
 * @event
 */
addItemSubmitButton.addEventListener('click', function(event) {
	event.preventDefault();

	const addItemType = document.getElementById('add-item-type').value;
	const addItemName = document.getElementById('add-item-name').value;
	const statusField = document.querySelector('input[name="status"]:checked');
	const addItemStatus = statusField ? (statusField.value === "1" ? "Enable" : "Disable") : null;

	// Reset previous errors
	let isValid = true; // Track overall form validity

	// Validate Name
	if (!namePattern.test(addItemName)) {
			nameInput.classList.add('error-border');
			errors.name.textContent = 'Invalid Name: Name should only contain letters and spaces without numbers or symbols.';
			isValid = false;
	} else {
			nameInput.classList.remove('error-border');
			errors.name.textContent = '';
	}

	// Validate Status
	if (!statusField) {
			errors.status.textContent = 'Please, choose the status.';
			isValid = false;
	} else {
			errors.status.textContent = '';
	}

	const itemData = {
			type: addItemType,
			name: addItemName,
			status: addItemStatus
	}

	if (addItemType === 'book') {
			itemData.isbn = document.getElementById('add-isbn-no').value;
			itemData.author = document.getElementById('add-book-author').value;
			itemData.category = document.getElementById('add-book-category').value;
			itemData.library = document.getElementById('add-book-library').value;
			itemData.copies = document.getElementById('add-copies').value;

			if (!isbnPattern.test(itemData.isbn)) {
					isbnInput.classList.add('error-border');
					errors.isbn.textContent = 'Invalid ISBN: ISBN should only contain numbers and hyphens.';
					isValid = false;
			} else {
					isbnInput.classList.remove('error-border');
					errors.isbn.textContent = '';
			}

			if (!itemData.copies || isNaN(itemData.copies) || parseInt(itemData.copies) <= 0) {
					copiesInput.classList.add('error-border');
					errors.copies.textContent = 'Please enter a valid number of copies (greater than 0).';
					isValid = false;
			} else {
					copiesInput.classList.remove('error-border');
					errors.copies.textContent = '';
			}

			if (!itemData.author) {
					errors.author.textContent = 'Please select an author.';
					isValid = false;
			} else {
					errors.author.textContent = '';
			}

			if (!itemData.category) {
					errors.category.textContent = 'Please select a category.';
					isValid = false;
			} else {
					errors.category.textContent = '';
			}

			if (!itemData.library) {
					errors.library.textContent = 'Please select a library.';
					isValid = false;
			} else {
					errors.library.textContent = '';
			}
	}

	if (!isValid) {
			return;
	}

	fetch('add_item.php', {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify(itemData)
	})
	.then(response => response.json())
	.then(data => {
			if (data.success) {
					alert('Item added successfully!');
					addEverythingWindow.style.display = 'none';
			} else {
					alert(`Failed to add ${addItemType}: ` + data.message);
			}
	})
	.catch(error => console.error(`Error adding ${addItemType}:`, error));
});


/**
 * Handles deletion of items.
 * Asks for confirmation before redirecting to the PHP script to delete the item.
 * 
 * @event
 */
deleteButtons.forEach(button => {
	button.addEventListener('click', function (event) {
		const itemId = event.target.getAttribute('data-id');
		const itemName = event.target.getAttribute('data-name');
		const itemType = event.target.getAttribute('data-type');

		console.log(itemId);

		let str = `Are you sure you want to delete this ${itemType}: ${itemName}?`;

		if (itemType !== 'book') {
			str += `\n• All the books with this ${itemType} will be deleted.`;
		}

		if (confirm(str)) {
			fetch('delete_item.php', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json'
				},
				body: JSON.stringify({
					id: itemId,
					type: itemType,
					action: 'delete'
				})
			})
			.then(response => {
				if (!response.ok) {
					throw new Error(`Server responded with status: ${response.status}`);
				}
				return response.json();
			})
			.then(data => {
				if (data.success) {
					alert('Item deleted successfully!');
					location.reload();
				} else {
					alert(`Failed to delete item: ${data.message}`);
				}
			})
			.catch(error => {
				console.error('Error deleting item:', error);
				alert(`An error occurred while trying to delete the item: ${error.message}`);
			});
		}
	});
});


/**
 * Handles editing of items.
 * Opens the edit window and populates fields with existing item data.
 * 
 * @event
 */
editButtons.forEach(button => {
	button.addEventListener('click', function(event) {
		const itemId = event.target.getAttribute('data-id');
		const itemType = event.target.getAttribute('data-type');
		document.getElementById('edit-item-id').value = itemId;
		document.getElementById('edit-item-type').value = itemType;

		// AJAX call to fetch item data
		fetch(`get_item_data.php?id=${itemId}&type=${itemType}`)
			.then(response => response.json())
			.then(data => {
				
				document.getElementById('edit-item-title').innerText = `Edit ${itemType}`;
				document.getElementById('edit-item-name').value = data.name;
				
				//Editing form 
				document.getElementById('item-name').innerText = `"${data.name}"`;

				if (data.status === 'Enable') {
					document.getElementById('edit-yes').checked = true;
				} else {
					document.getElementById('edit-no').checked = true;
				}
			
				// Populate additional fields if editing a book
				if (itemType === 'book') {
					document.getElementById('edit-isbn-no').value = data.isbn;
					document.getElementById('edit-book-author').value = data.author;
					document.getElementById('edit-book-category').value = data.category;
					document.getElementById('edit-book-library').value = data.library;
					document.getElementById('edit-copies').value = data.copies;
					document.getElementById('edit-book-section').style.display = 'block';
					
				} else {
					document.getElementById('edit-book-section').style.display = 'none';
				}

				// Display the edit window
				editItemWindow.style.display = 'flex';
			})
			.catch(error => console.error('Error fetching item data:', error));
	});
}); 

const editErrors = {
	name: document.getElementById('edit-name-error'),
	isbn: document.getElementById('edit-isbn-error'),
	copies: document.getElementById('edit-copies-error'),
	author: document.getElementById('edit-author-error'),
	category: document.getElementById('edit-category-error'),
	library: document.getElementById('edit-library-error')
};

const editNameInput = document.getElementById('edit-item-name');
const editIsbnInput = document.getElementById('edit-isbn-no');
const editCopiesInput = document.getElementById('edit-copies');

/**
 * Handles the form submission for editing an item.
 * Validates the form and sends an AJAX request to update the item.
 * 
 * @event
 */
editItemWindow.addEventListener('submit', function(event) {
		event.preventDefault(); 

		const itemId = document.getElementById('edit-item-id').value;
		const itemType = document.getElementById('edit-item-type').value;
		const itemName = document.getElementById('edit-item-name').value;
		const itemStatus = document.querySelector('input[name="edit-status"]:checked').value === "1" ? "Enable" : "Disable";

		let isValid = true;

		if (!namePattern.test(itemName)) {
			editNameInput.classList.add('error-border');
			editErrors.name.textContent = 'Invalid Name: Name should only contain letters and spaces without numbers or symbols.';
			isValid = false;
		} else {
				editNameInput.classList.remove('error-border');
				editErrors.name.textContent = '';
		}

		let postData = {
			id: itemId,
			type: itemType,
			name: itemName, 
			status: itemStatus, 
		}; 

		if(itemType == 'book') {
			postData.isbn = document.getElementById('edit-isbn-no').value; 
			postData.author = document.getElementById('edit-book-author').value; 
			postData.category = document.getElementById('edit-book-category').value;
      postData.library = document.getElementById('edit-book-library').value;
      postData.copies = document.getElementById('edit-copies').value; 

			if (!isbnPattern.test(postData.isbn)) {
				editIsbnInput.classList.add('error-border');
				editErrors.isbn.textContent = 'Invalid ISBN: ISBN should only contain numbers and hyphens.';
				isValid = false;
			} else {
					editIsbnInput.classList.remove('error-border');
					editErrors.isbn.textContent = '';
			}
			if (!postData.copies || isNaN(postData.copies) || parseInt(postData.copies) <= 0) {
					editCopiesInput.classList.add('error-border');
					editErrors.copies.textContent = 'Please enter a valid number of copies (greater than 0).';
					isValid = false;
			} else {
					editCopiesInput.classList.remove('error-border');
					editErrors.copies.textContent = '';
			}
			if (!postData.author) {
					editErrors.author.textContent = 'Please select an author.';
					isValid = false;
			} else {
					editErrors.author.textContent = '';
			}
			if (!postData.category) {
					editErrors.category.textContent = 'Please select a category.';
					isValid = false;
			} else {
					editErrors.category.textContent = '';
			}
			if (!postData.library) {
					editErrors.library.textContent = 'Please select a library.';
					isValid = false;
			} else {
					editErrors.library.textContent = '';
			}
		}

		if (!isValid) {
			return;
		}

		fetch('update_item.php', {
			method: 'POST', 
			headers: { 'Content-Type': 'application/json' }, 
			body: JSON.stringify(postData)
		})
		.then(response => response.json())
		.then(data => {
			if(data.success) {
				alert('Item updated sucessfully!');
				editItemWindow.style.display = 'none';
			} else {
				alert('Failed to update item!');
			}
		})
		.catch(error => console.error('Error updating item: ', error));
});