<?php
include("admin_auth.php");
include("../config/db.php");
$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orders | Admin</title>
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap');
        body { font-family: 'Inter', sans-serif; background: #1a1a1a; color: #fff; padding: 40px; }
        
        .container { max-width: 1000px; margin: 0 auto; }
        h2 { font-family: 'Playfair Display', serif; color: #D4AF37; font-size: 32px; margin-bottom: 30px; border-bottom: 1px solid #333; padding-bottom: 20px; }

        .table-card { background: rgba(255,255,255,0.05); border-radius: 16px; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 20px; background: rgba(0,0,0,0.3); color: #D4AF37; font-size: 14px; }
        td { padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.05); }

        .status-badge { padding: 5px 12px; border-radius: 15px; font-size: 12px; font-weight: 600; }
        .status-Completed { background: rgba(74, 222, 128, 0.2); color: #4ade80; }
        .status-Pending { background: rgba(250, 204, 21, 0.2); color: #facc15; }

        .btn-link { color: #fff; text-decoration: none; border: 1px solid #555; padding: 6px 12px; border-radius: 6px; font-size: 13px; transition: 0.3s; }
        .btn-link:hover { background: #D4AF37; border-color: #D4AF37; color: #000; }
        
        .back-link { display: inline-block; margin-top: 20px; color: #D4AF37; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Orders Dashboard</h2>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Type</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td>#<?= $row['id']; ?></td>
                    <td><?= $row['payment_method']; ?></td>
                    <td style="font-weight: 600;">Rs <?= $row['total_amount']; ?></td>
                    <td>
                        <span class="status-badge status-<?= $row['status'] ?: 'Pending' ?>">
                            <?= $row['status'] ?: 'Pending' ?>
                        </span>
                    </td>
                    <td>
                        <a href="../customer/invoice.php?id=<?= $row['id']; ?>" class="btn-link" target="_blank">View Invoice</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    
    <a href="sidebar.php" class="back-link">← Back to Dashboard</a>
</div>

<script src="../assets/cursor.js"></script>
</body>
</html>