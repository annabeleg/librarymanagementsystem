<?php 

/**
 * Profile Page for displaying and updating user profile information.
 *
 * This script handles displaying the user's current profile information, such as username, email, user role, and profile picture.
 * It also allows users to update their profile details, including their username, password, and profile picture (if applicable).
 */

	include 'header.php';
    include 'database_connection.php';

    $isMainAdmin = $_SESSION['user_role'] === 'Main Admin';

    if (isset($_SESSION['change_success'])) {
        echo '<div class="notification success">' . $_SESSION['change_success'] . '</div>';
        unset($_SESSION['change_success']);
    }

    if (isset($_SESSION['avatar_change_success'])) {
        echo '<div class="notification success">' . $_SESSION['avatar_change_success'] . '</div>';
        unset($_SESSION['avatar_change_success']);
    }

    if (!isset($_SESSION['form_submitted'])) {
        unset($_SESSION['form_data']);
        unset($_SESSION['form_errors']);
    } else {
        unset($_SESSION['form_submitted']);
    }

    if ($isMainAdmin) {
        $stmt = $connection->prepare('SELECT admin_username, admin_email FROM 
        admin');
        $stmt->execute();
        $result = $stmt->get_result();
        $userData = $result->fetch_assoc();
        $username = htmlspecialchars($userData['admin_username']);
        $email = htmlspecialchars($userData['admin_email']);
        $userRole = 'Main Admin';
    } else {
        $userId = $_SESSION['user_id'];
        $stmt = $connection->prepare('SELECT user_name, user_role, user_email_address, user_profile_pic FROM 
        user WHERE user_id = ?');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $userData = $result->fetch_assoc();
        $username = htmlspecialchars($userData['user_name']);
        $email = htmlspecialchars($userData['user_email_address']);
        $userRole = htmlspecialchars($userData['user_role']);
        $profilePic = !empty($userData['user_profile_pic']) ? 
        htmlspecialchars($userData['user_profile_pic']) : 'assets/default-profile.jpg';
    }

    $formErrors = isset($_SESSION['form_errors']) ? $_SESSION['form_errors'] : [];
    $formData = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : ['username' => ''];

    
?>

<body>
    <div class="profile-container">
        <form action="update_profile.php" id="update-profile-form" method="POST" enctype="multipart/form-data" novalidate>
            <?php if (!$isMainAdmin): ?>
                <div class="profile-header">
                    <img id="profile-pic-preview" src="<?php echo $profilePic ?>" 
                    alt="Profile Picture" class="profile-pic">
                    <br>
                    <label class="upload-btn" for="profile_picture">
                        Change Photo
                        <input type="file" id="profile_picture" name="profile_picture">
                    </label>
                    <div class="error" id="profile-pic-error">
                        <?php echo isset($formErrors['profile_picture']) ? $formErrors['profile_picture'] : ''; ?>
                    </div>
                </div>
            <?php endif; ?>
            <div>
                <label for="user-role">User Role</label>
                <input type="text" id="user-role" name="user-role" 
                class = "login-input"
                value="<?php echo $userRole; ?>" readonly>
            </div>
            <br>
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" 
                class = "login-input"
                value="<?php echo $email; ?>" readonly>
            </div>
            <br>
            <div>
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" 
                class = "login-input <?php echo isset($formErrors['username']) ? 'error-border' : ''; ?>"
                value="<?php echo isset($formErrors['username']) ? htmlspecialchars($formData['username']) : $username; ?>"
                <?php if ($isMainAdmin): ?> readonly <?php endif; ?>>
            </div>
            <div class="error" id="username-error">
                <?php echo isset($formErrors['username']) ? $formErrors['username'] : ''; ?>
            </div>
            <br>
            <?php if (!$isMainAdmin): ?>
            <div>
                <label for="password">Current Password:</label>
                <input type="password" id="password" name="password" 
                placeholder="Enter current password" 
                class = "login-input <?php echo isset($formErrors['password']) ? 'error-border' : ''; ?>">
            </div>
            <div class="error" id="current-password-error">
                <?php echo isset($formErrors['password']) ? $formErrors['password'] : ''; ?>
            </div>
            <br>
            <div>
                <label for="new-password">New Password:</label>
                <input type="password" id="new-password" name="new-password" 
                class = "login-input"
                placeholder="Enter new password">
            </div>
            <div class="error" id="password-error"></div>
            <br>
            <div>
                <label for="confirm-password">Confirm New Password:</label>
                <input type="password" id="confirm-password" name="confirm-password" 
                class = "login-input"
                placeholder="Confirm new password">
            </div>
            <div class="error" id="confirm-password-error"></div>
            
            <br>
            <button type="submit" class="save-btn">Save Changes</button>
            <?php endif; ?>
        </form>
    </div>
    <script src="profile.js"></script>
</body>