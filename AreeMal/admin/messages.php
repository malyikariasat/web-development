<?php
include("admin_auth.php");
include("../config/db.php");
$msgs = mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messages | Admin</title>
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
	<script src="../assets/cursor.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap');
        body { font-family: 'Inter', sans-serif; background: #1a1a1a; color: #fff; padding: 40px; }
        
        .container { max-width: 1000px; margin: 0 auto; }
        h2 { font-family: 'Playfair Display', serif; color: #D4AF37; font-size: 32px; margin-bottom: 30px; border-bottom: 1px solid #333; padding-bottom: 20px; }

        .table-card { background: rgba(255,255,255,0.05); border-radius: 16px; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px 20px; background: rgba(0,0,0,0.3); color: #aaa; }
        td { padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.05); }

        .wa-btn {
            background: #25D366; color: #fff; text-decoration: none; padding: 8px 15px; border-radius: 50px; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;
        }
        .wa-btn:hover { background: #1ebc57; }

        .back-link { display: inline-block; margin-top: 20px; color: #D4AF37; text-decoration: none; }
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>

<div class="container">
    <h2>Customer Inquiries</h2>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Message</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($m = mysqli_fetch_assoc($msgs)) { ?>
                <tr>
                    <td style="color: #888; font-size: 13px;"><?= $m['created_at']; ?></td>
                    <td style="font-weight: 600;"><?= $m['name']; ?><br><span style="font-weight: 400; color: #aaa; font-size: 12px;"><?= $m['phone']; ?></span></td>
                    <td style="color: #ddd;"><?= $m['message']; ?></td>
                    <td>
                        <a href="https://wa.me/<?= $m['phone']; ?>" target="_blank" class="wa-btn">
                             Reply
                        </a>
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