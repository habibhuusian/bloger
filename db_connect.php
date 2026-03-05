<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Bloger</title>
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --bg-color: #f3f4f6;
            --card-bg: #ffffff;
            --text-color: #1f2937;
            --border-color: #e5e7eb;
        }
 
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 0;
        }
 
        .navbar {
            background: var(--card-bg);
            padding: 1rem 2rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
 
        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(to right, #4f46e5, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
 
        .nav-links a {
            color: var(--text-color);
            text-decoration: none;
            margin-left: 1.5rem;
            font-weight: 500;
        }
 
        .nav-links a:hover {
            color: var(--primary-color);
        }
 
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
 
        .welcome-card {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }
 
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
 
        .action-card {
            background: var(--card-bg);
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
            text-decoration: none;
            color: inherit;
            border: 1px solid transparent;
        }
 
        .action-card:hover {
            transform: translateY(-2px);
            border-color: var(--primary-color);
        }
 
        .action-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">Bloger Dashboard</div>
        <div class="nav-links">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_email']); ?></span>
            <a href="index.php">View Site</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
 
    <div class="container">
        <div class="welcome-card">
            <h1 style="margin-top: 0;">Welcome back!</h1>
            <p>This is your admin dashboard where you can manage your blog.</p>
        </div>
 
        <div class="actions-grid">
            <a href="create.php" class="action-card">
                <div class="action-title">Write New Post</div>
                <p>Create a new blog post with the rich text editor.</p>
            </a>
 
            <a href="#" class="action-card">
                <div class="action-title">Manage Posts</div>
                <p>Edit or delete existing posts.</p>
            </a>
 
            <a href="#" class="action-card">
                <div class="action-title">Comments</div>
                <p>Moderate user comments.</p>
            </a>
 
            <a href="#" class="action-card">
                <div class="action-title">Settings</div>
                <p>Configure blog settings.</p>
            </a>
        </div>
    </div>
</body>
</html>
 
Syntax highlighting powered by GeSHi
Help Guide | License
Powered by 
