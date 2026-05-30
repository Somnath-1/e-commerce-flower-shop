<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

// Initialize search variables
$search_query = "";
$where_clause = "";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_query = mysqli_real_escape_string($conn, $_GET['search']);
    $where_clause = "WHERE name LIKE '%$search_query%' OR email LIKE '%$search_query%'";
}

// Fetch total user count
$total_users_result = mysqli_query($conn, "SELECT COUNT(id) AS total_users FROM users");
$total_users_row = mysqli_fetch_assoc($total_users_result);
$total_users = $total_users_row['total_users'];

// Fetch users with search filter
$users = mysqli_query($conn, "SELECT id, name, email, created_at FROM users $where_clause ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        :root {
            --primary-color: #ff69b4; /* Hot Pink */
            --secondary-color: #fce4ec; /* Light Pink */
            --dark-color: #333;
            --light-color: #f9f9f9;
            --white-color: #fff;
            --border-color: #eee;
            --delete-color: #dc3545;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-color);
            color: var(--dark-color);
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: var(--white-color);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--border-color);
        }

        .header-section h2 {
            font-weight: 600;
            color: var(--primary-color);
            margin: 0;
        }

        .back-link {
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: var(--primary-color);
        }

        .user-count {
            font-size: 16px;
            font-weight: 500;
            color: var(--primary-color);
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .search-form {
            display: flex;
            gap: 10px;
        }

        .search-form input[type="text"] {
            border: 1px solid var(--border-color);
            border-radius: 5px;
            padding: 8px 12px;
            font-size: 14px;
            width: 250px;
            transition: border-color 0.3s ease;
        }

        .search-form input[type="text"]:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        .search-form button {
            background-color: var(--primary-color);
            color: var(--white-color);
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .search-form button:hover {
            background-color: #e65a9e;
        }

        .user-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .user-table th, .user-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .user-table th {
            background-color: var(--secondary-color);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            color: var(--dark-color);
        }
        
        .user-table tr:last-child td {
            border-bottom: none;
        }

        .user-table tr:hover {
            background-color: var(--light-color);
        }

        .action-buttons a {
            text-decoration: none;
            color: var(--white-color);
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 500;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .action-buttons a:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .delete-btn {
            background-color: var(--delete-color);
        }
        
        .no-users-message {
            text-align: center;
            font-size: 18px;
            color: #6c757d;
            padding: 50px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h2>Manage Users</h2>
            <a href="dashboard.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
        
        <div class="toolbar">
            <span class="user-count">Total Users: <?php echo $total_users; ?></span>
            <form action="" method="get" class="search-form">
                <input type="text" name="search" placeholder="Search by name or email" value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit">
                    <i class="fas fa-search"></i> Search
                </button>
            </form>
        </div>

        <?php if (mysqli_num_rows($users) > 0): ?>
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Registered On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($u = mysqli_fetch_assoc($users)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($u['id']); ?></td>
                            <td><?php echo htmlspecialchars($u['name']); ?></td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td><?php echo htmlspecialchars($u['created_at']); ?></td>
                            <td class="action-buttons">
                                <a href="delete_user.php?id=<?php echo htmlspecialchars($u['id']); ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this user?');">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-users-message">No users found.</p>
        <?php endif; ?>
    </div>
</body>
</html>