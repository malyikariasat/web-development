<?php
include("admin_auth.php");
include("../config/db.php");
$users = mysqli_query($conn, "SELECT * FROM customers ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users | Admin</title>
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap');
        body { font-family: 'Inter', sans-serif; background: #1a1a1a; color: #fff; padding: 40px; }
        
        .container { max-width: 1100px; margin: 0 auto; }
        h2 { font-family: 'Playfair Display', serif; color: #D4AF37; font-size: 32px; margin-bottom: 30px; border-bottom: 1px solid #333; padding-bottom: 20px; }

        .table-card { background: rgba(255,255,255,0.05); border-radius: 16px; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px 20px; background: rgba(0,0,0,0.3); color: #aaa; font-size: 13px; text-transform: uppercase; }
        td { padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.05); color: #eee; }
        
        .back-link { display: inline-block; margin-top: 20px; color: #D4AF37; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Registered Customers</h2>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Address</th>
                </tr>
            </thead>
            <tbody>
                <?php while($u = mysqli_fetch_assoc($users)) { ?>
                <tr>
                    <td>#<?= $u['id']; ?></td>
                    <td style="font-weight: 600;"><?= $u['name']; ?></td>
                    <td><?= $u['phone']; ?></td>
                    <td><?= $u['email']; ?></td>
                    <td style="color: #aaa; font-size: 14px;"><?= $u['address']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    
    <a href="sidebar.php" class="back-link">← Back to Dashboard</a>
</div>

</body>
</html>