<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Role Checker</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="container">
        <section class="login-card">
            <h1>Login Role Checker</h1>
            <p class="subtitle">Enter your credentials to check access</p>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter username"
                        value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter password"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="">Select a role</option>
                        <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                        <option value="editor" <?php echo (isset($_POST['role']) && $_POST['role'] === 'editor') ? 'selected' : ''; ?>>Editor</option>
                        <option value="viewer" <?php echo (isset($_POST['role']) && $_POST['role'] === 'viewer') ? 'selected' : ''; ?>>Viewer</option>
                    </select>
                </div>

                <button type="submit" class="btn-login">Check Login Access</button>
            </form>

            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Create variables for username, password, and role
                $username = trim($_POST['username']);
                $password = $_POST['password'];
                $role = $_POST['role'];

                // Valid credentials for demo purposes
                $validUsers = [
                    'admin'  => ['password' => 'admin123',  'role' => 'admin'],
                    'editor' => ['password' => 'edit123',   'role' => 'editor'],
                    'viewer' => ['password' => 'view123',   'role' => 'viewer'],
                ];

                // if/else: check login access
                if (
                    isset($validUsers[$username]) &&
                    $validUsers[$username]['password'] === $password &&
                    $validUsers[$username]['role'] === $role
                ) {
                    $accessGranted = true;
                    $message = 'Login successful! Access granted.';
                } else {
                    $accessGranted = false;
                    $message = 'Login failed. Invalid username, password, or role.';
                }

                // Ternary operator: set status class and label
                $statusClass = $accessGranted ? 'success' : 'error';
                $statusLabel = $accessGranted ? 'Access Granted' : 'Access Denied';

                echo '<div class="result ' . $statusClass . '">';
                echo '<h2>' . htmlspecialchars($statusLabel) . '</h2>';
                echo '<p>' . htmlspecialchars($message) . '</p>';

                // switch: determine access level based on role
                if ($accessGranted) {
                    echo '<p class="role-access"><strong>Role:</strong> ' . htmlspecialchars($role) . '</p>';
                    echo '<p class="permissions">';

                    switch ($role) {
                        case 'admin':
                            echo 'Full access — manage users, settings, and all content.';
                            break;
                        case 'editor':
                            echo 'Editor access — create, edit, and publish content.';
                            break;
                        case 'viewer':
                            echo 'Viewer access — read-only access to content.';
                            break;
                        default:
                            echo 'Unknown role — no permissions assigned.';
                            break;
                    }

                    echo '</p>';
                }

                echo '</div>';
            }
            ?>

            <aside class="demo-info">
                <h3>Demo Accounts</h3>
                <ul>
                    <li><strong>admin</strong> / admin123 / Admin</li>
                    <li><strong>editor</strong> / edit123 / Editor</li>
                    <li><strong>viewer</strong> / view123 / Viewer</li>
                </ul>
            </aside>
        </section>
    </main>
</body>
</html>
