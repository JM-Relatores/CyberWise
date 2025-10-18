
<?php
require_once 'session_manager.php';

// Get current page filename
$current_page = basename($_SERVER['PHP_SELF']);

// List of public pages that don't require login (from session_manager.php)
$public_pages = [
    'contact.php',
    'about.php',
    'index.php',
    'login.php',
    'register.php',
    'logout.php',
    
    // Add other public pages here
];

// Check if current page is public
$is_public_page = in_array($current_page, $public_pages);

// UPDATED LOGIC: Determine menu based on both login status AND page type
// Show public menu if: User is not logged in OR the current page is a public page
$show_public_menu = !isset($_SESSION['user_id']) || $is_public_page;

// Show private menu if: User is logged in AND the current page is NOT a public page
$show_private_menu = isset($_SESSION['user_id']) && !$is_public_page;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberWise</title>
    <style>
        .cw-header {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            z-index: 1000;
        }

        /* Logo */
        .cw-logo {
            font-size: 23px;
            font-weight: bold;
            color: white;
        }

        /* Navigation */
        .cw-nav-menu {
            list-style: none;
            display: flex;
            gap: 15px;
            padding: 0;
            padding-right: 30px;
        }

        .cw-nav-item {
            display: inline;
        }

        .cw-nav-link {
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 10px;
        }

        /* Navigation Buttons with Glow */
        .cw-btn-primary {
            background: #FC6A0A;
            padding: 12px 25px;
            border-radius: 10px;
            color: rgb(255, 255, 255);
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: 0.2s ease-in-out;
            box-shadow: 0 0 15px rgba(252, 106, 10, 0.6); /* Soft orange glow */
        }

        /* Hover Effect with More Glow */
        .cw-btn-primary:hover {
            background:rgba(250, 207, 178, 0.94);
            color:rgb(0, 0, 0);
            transform: scale(1.1);
            box-shadow: 0 0 25px rgba(255, 111, 0, 0.8), 0 0 40px rgba(252, 106, 10, 1); /* Stronger glow */
        }

        .cw-btn-secondary {
            background:rgb(231, 36, 36);
            padding: 12px 25px;
            border-radius: 10px;
            color: rgb(255, 255, 255);
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: 0.2s ease-in-out;
            box-shadow: 0 0 15px rgba(252, 106, 10, 0.6); /* Soft orange glow */
        }

        /* Hover Effect with More Glow */
        .cw-btn-secondary:hover {
            background: rgb(0, 0, 0);
            color: #F5ECE4;
            transform: scale(1.1);
            box-shadow: 0 0 25px rgb(255, 0, 0), 0 0 40px rgba(0, 0, 0, 0.8); /* Stronger glow */
        }

        /* Back arrow style */
        .back-arrow {
            position: absolute;
            top: 20px;
            left: 20px;
            font-size: 24px;
            color: white;
            text-decoration: none;
            transition: 0.2s ease-in-out;
        }

        .back-arrow:hover {
            transform: scale(1.2);
            color: #FC6A0A;
        }

        /* Body Padding to Prevent Overlapping */
        body {
            font-family: Arial, sans-serif;
            background-size: cover;
            color: white;
            padding-top: 80px; /* Adjust padding-top to match header height */
            overflow-x: hidden; /* Prevent horizontal scrolling */
        }
    </style>
</head>
<body>

    <header class="cw-header">
        <div class="cw-logo">
            <?php if ($show_private_menu): ?>
                Welcome to CyberWise, <?php echo htmlspecialchars($_SESSION['username']); ?>
            <?php else: ?>
                Welcome to CyberWise
            <?php endif; ?>
        </div>
        <nav>
            <ul class="cw-nav-menu">
                <?php if ($show_private_menu): ?>
                    <!-- Private menu (for logged-in users on non-public pages) -->
                    <li class="cw-nav-item"><a href="dashboard.php" class="cw-btn-primary">Dashboard</a></li>
                    <li class="cw-nav-item"><a href="lessons.php" class="cw-btn-primary">Lessons</a></li>
                    <li class="cw-nav-item"><a href="quizzes.php" class="cw-btn-primary">Quizzes</a></li>
                    <li class="cw-nav-item"><a href="logout.php" class="cw-btn-secondary">Logout</a></li>
                <?php else: ?>
                    <!-- Public menu for public pages or non-logged in users -->
                    <li class="cw-nav-item"><a href="index.php" class="cw-btn-primary">Home</a></li>
                    <li class="cw-nav-item"><a href="about.php" class="cw-btn-primary">About</a></li>
                    <li class="cw-nav-item"><a href="contact.php" class="cw-btn-primary">Contact</a></li>
                    <li class="cw-nav-item"><a href="login.php" class="cw-btn-primary">Login</a></li>
                    <li class="cw-nav-item"><a href="register.php" class="cw-btn-primary">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <?php 
    // Add back arrow for login and register pages only
    if ($current_page === 'login.php' || $current_page === 'register.php'): ?>
        <a href="index.php" class="back-arrow">&#8592;</a>
    <?php endif; ?>

</body>
</html>