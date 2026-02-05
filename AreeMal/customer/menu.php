<?php
session_start();
include("../config/db.php");
$cats = mysqli_query($conn, "SELECT * FROM categories");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu | AreeMal Cafe</title>
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;900&family=Inter:wght@400;500;600&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --primary-gold: #D4AF37; --dark-bg: #1a1a1a; }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f0f0f;
            color: #fff;
            padding-bottom: 50px;
        }

        /* HEADER */
        .header {
            background: rgba(20, 20, 20, 0.9);
            backdrop-filter: blur(20px);
            padding: 15px 40px;
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(212,175,55,0.2);
        }
        
        .logo-small { width: 45px; height: 45px; border-radius: 50%; border: 2px solid var(--primary-gold); object-fit: cover; }
        .brand-header { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--primary-gold); font-weight: 700; margin-left: 10px; }
        
        .nav-links { display: flex; align-items: center; gap: 20px; }
        .nav-links a { color: #fff; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .nav-links a:hover { color: var(--primary-gold); }

        /* CONTENT */
        .container { max-width: 1400px; margin: 40px auto; padding: 0 20px; }

        .cat-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: var(--primary-gold);
            margin: 40px 0 20px;
            border-bottom: 2px solid rgba(212,175,55,0.3);
            display: inline-block;
            padding-bottom: 5px;
        }

        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; }

        .menu-card {
            background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px; overflow: hidden; transition: 0.4s; position: relative;
            display: flex; flex-direction: column;
        }

        .menu-card:hover { transform: translateY(-5px); border-color: var(--primary-gold); box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .card-img { width: 100%; height: 220px; object-fit: cover; }
        .card-body { padding: 20px; display: flex; flex-direction: column; flex-grow: 1; }
        .item-name { font-size: 18px; font-weight: 600; margin-bottom: 5px; color: #fff; }
        .item-desc { font-size: 13px; color: #aaa; margin-bottom: 15px; flex-grow: 1; }
        .item-price { color: var(--primary-gold); font-size: 18px; font-weight: 700; margin-bottom: 15px; display: block; }

        .cart-form { display: flex; gap: 10px; margin-top: auto; }
        .qty-input { width: 60px; padding: 8px; border-radius: 8px; border: 1px solid #333; background: #111; color: #fff; text-align: center; }

        .add-btn {
            flex: 1; background: linear-gradient(135deg, var(--primary-gold), #B8860B);
            border: none; color: #fff; padding: 10px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.3s;
        }
        .add-btn:hover { opacity: 0.9; }
    </style>
</head>
<body>

    <header class="header">
        <a href="home.php" style="text-decoration: none; display: flex; align-items: center;">
            <img src="../assets/images/logo.jpeg" alt="Logo" class="logo-small">
            <span class="brand-header">AreeMal</span>
        </a>
        
        <nav class="nav-links">
            <a href="view_cart.php">🛒 Your Cart</a>
			<a href="home.php">Go Back </a>
            <a href="../auth/logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <?php while($cat = mysqli_fetch_assoc($cats)) { ?>
            <h2 class="cat-title"><?= $cat['category_name']; ?></h2>
            <div class="menu-grid">
                <?php
                $items = mysqli_query($conn, "SELECT * FROM menu WHERE category_id={$cat['id']} AND status='Available'");
                while($row = mysqli_fetch_assoc($items)) {
                ?>
                <div class="menu-card">
                    <img src="../assets/images/<?= $row['image']; ?>" class="card-img" alt="Item">
                    <div class="card-body">
                        <div class="item-name"><?= $row['name']; ?></div>
                        <div class="item-desc"><?= $row['description']; ?></div>
                        <span class="item-price">Rs <?= $row['price']; ?></span>
                        <form method="post" action="cart.php" class="cart-form">
                            <input type="hidden" name="menu_id" value="<?= $row['id']; ?>">
                            <input type="number" name="qty" value="1" min="1" class="qty-input">
                            <button class="add-btn">Add to Cart</button>
                        </form>
                    </div>
                </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>

    <script src="../assets/cursor.js"></script>
</body>
</html>