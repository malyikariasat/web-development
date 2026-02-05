<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// 1. Get the logged-in user's email
$user_id = $_SESSION['user_id'];
$user_query = mysqli_query($conn, "SELECT email, name FROM users WHERE id='$user_id'");
$user_info = mysqli_fetch_assoc($user_query);
$user_email = $user_info['email'];

// 2. Fetch Orders associated with this email
$orders_query = mysqli_query($conn, "
    SELECT o.id, o.total_amount, o.status, o.payment_method, o.created_at
    FROM orders o
    JOIN customers c ON o.user_id = c.id
    WHERE c.email = '$user_email'
    ORDER BY o.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History | AreeMal</title>
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
	<script src="../assets/cursor.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;900&family=Inter:wght@400;500;600&display=swap');
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --primary-gold: #D4AF37; --dark-bg: #1a1a1a; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 100%);
            min-height: 100vh;
            color: #fff;
            padding: 40px 20px;
        }

        .container { max-width: 1000px; margin: 0 auto; }

        /* HEADER */
        .header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 40px; padding-bottom: 20px;
            border-bottom: 1px solid rgba(212,175,55,0.2);
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: var(--primary-gold);
        }

        .back-btn {
            text-decoration: none; color: #fff; font-size: 14px;
            display: flex; align-items: center; gap: 8px; transition: 0.3s;
        }
        .back-btn:hover { color: var(--primary-gold); }

        /* TABLE CARD */
        .table-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 30px;
            overflow-x: auto;
            backdrop-filter: blur(10px);
            animation: slideUp 0.8s ease-out;
        }

        table { width: 100%; border-collapse: collapse; min-width: 600px; }
        
        th { 
            text-align: left; color: #aaa; font-weight: 500; font-size: 13px; 
            padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.1);
            text-transform: uppercase; letter-spacing: 1px;
        }
        
        td { 
            padding: 20px 15px; 
            border-bottom: 1px solid rgba(255,255,255,0.05);
            font-size: 15px;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,0.02); }

        .price { color: #fff; font-weight: 700; color: var(--primary-gold); }

        /* STATUS BADGES */
        .status-badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .status-Completed { background: rgba(16, 185, 129, 0.15); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.3); }
        .status-Pending { background: rgba(245, 158, 11, 0.15); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.3); }

        .action-btn {
            text-decoration: none; color: #fff;
            background: rgba(255,255,255,0.1); padding: 8px 16px;
            border-radius: 8px; font-size: 13px; transition: 0.3s;
        }
        .action-btn:hover { background: var(--primary-gold); color: #000; }

        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>

    <div class="container">
        
        <div class="header">
            <h1 class="page-title">Order History</h1>
            <a href="home.php" class="back-btn">← Back to Dashboard</a>
        </div>

        <div class="table-card">
            <?php if(mysqli_num_rows($orders_query) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Total Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($order = mysqli_fetch_assoc($orders_query)): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td style="color: #888;"><?php echo isset($order['created_at']) ? date('M d, Y', strtotime($order['created_at'])) : '-'; ?></td>
                            <td class="price">Rs <?php echo $order['total_amount']; ?></td>
                            <td><?php echo $order['payment_method']; ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $order['status']; ?>">
                                    <?php echo $order['status'] ?: 'Pending'; ?>
                                </span>
                            </td>
                            <td>
                                <a href="invoice.php?id=<?php echo $order['id']; ?>" class="action-btn">View Invoice</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="text-align:center; padding: 40px; color: #888;">
                    You haven't placed any orders yet.
                </div>
            <?php endif; ?>
        </div>

    </div>

</body>
</html>