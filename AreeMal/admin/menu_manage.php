<?php
include("admin_auth.php");
include("../config/db.php");
$result = mysqli_query($conn, "SELECT * FROM menu");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Menu | Admin</title>
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
	<script src="../assets/cursor.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap');
        body { font-family: 'Inter', sans-serif; background: #1a1a1a; color: #fff; padding: 40px; }
        
        .container { max-width: 1200px; margin: 0 auto; }
        
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 1px solid #333; padding-bottom: 20px; }
        h2 { font-family: 'Playfair Display', serif; color: #D4AF37; font-size: 32px; }

        .add-btn {
            background: linear-gradient(135deg, #D4AF37, #B8860B);
            color: #fff; text-decoration: none; padding: 12px 25px; border-radius: 8px; font-weight: 600;
        }

        .table-card { background: rgba(255,255,255,0.05); border-radius: 16px; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 20px; background: rgba(0,0,0,0.3); color: #D4AF37; font-family: 'Playfair Display'; }
        td { padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.05); vertical-align: middle; }
        
        img { border-radius: 8px; border: 1px solid #444; object-fit: cover; }
        
        .action-link { margin-right: 10px; color: #aaa; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .action-link:hover { color: #fff; }
        .delete { color: #ff6b6b; } .delete:hover { color: #ff4c4c; }

        .back-link { display: inline-block; margin-top: 20px; color: #D4AF37; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Menu Management</h2>
        <a href="menu_add.php" class="add-btn">+ Add New Item</a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><img src="../assets/images/<?= $row['image']; ?>" width="60" height="60"></td>
                    <td style="font-weight: 600; font-size: 1.1rem;"><?= $row['name']; ?></td>
                    <td style="color: #D4AF37;">Rs <?= $row['price']; ?></td>
                    <td>
                        <span style="padding: 5px 10px; background: rgba(255,255,255,0.1); border-radius: 20px; font-size: 12px;">
                            <?= $row['status']; ?>
                        </span>
                    </td>
                    <td>
                        <a href="menu_edit.php?id=<?= $row['id']; ?>" class="action-link">✏️ Edit</a>
                        <a href="menu_delete.php?id=<?= $row['id']; ?>" class="action-link delete" onclick="return confirm('Delete this item?')">🗑️ Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    
    <a href="sidebar.php" class="back-link">← Back to Dashboard</a>
</div>

</body>
</html>