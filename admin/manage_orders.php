<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

// Fetch all orders
$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin</title>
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
            --success-color: #28a745;
            --pending-color: #ffc107;
            --shipped-color: #17a2b8;
            --cancelled-color: #dc3545;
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

        .order-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .order-table th, .order-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .order-table th {
            background-color: var(--secondary-color);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            color: var(--dark-color);
        }
        
        .order-table tr:last-child td {
            border-bottom: none;
        }

        .order-table tr:hover {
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

        .view-btn {
            background-color: var(--primary-color);
        }

        .update-btn {
            background-color: var(--success-color);
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 12px;
            display: inline-block;
        }
        
        .status-badge.pending {
            background-color: var(--pending-color);
            color: var(--dark-color);
        }
        
        .status-badge.processing {
            background-color: var(--shipped-color);
            color: var(--white-color);
        }
        
        .status-badge.shipped {
            background-color: var(--shipped-color);
            color: var(--white-color);
        }

        .status-badge.delivered {
            background-color: var(--success-color);
            color: var(--white-color);
        }
        
        .status-badge.cancelled {
            background-color: var(--cancelled-color);
            color: var(--white-color);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h2>Manage Orders</h2>
            <a href="dashboard.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <table class="order-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($order['id']); ?></td>
                        <td><?php echo htmlspecialchars($order['user_id']); ?></td>
                        <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                        <td>
                            <span class="status-badge <?php echo strtolower(htmlspecialchars($order['status'])); ?>">
                                <?php echo ucfirst(htmlspecialchars($order['status'])); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($order['created_at']); ?></td>
                        <td class="action-buttons">
                            <a href="view_order.php?id=<?php echo htmlspecialchars($order['id']); ?>" class="view-btn">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a href="update_order.php?id=<?php echo htmlspecialchars($order['id']); ?>" class="update-btn">
                                <i class="fas fa-edit"></i> Update
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>