<?php 
include("admin_auth.php"); // Ensure session check is included
include("../config/db.php"); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Item | Admin</title>
	<script src="../assets/cursor.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap');
        body { font-family: 'Inter', sans-serif; background: #1a1a1a; color: #fff; display: flex; justify-content: center; padding: 40px; }
        
        .form-card {
            background: rgba(255,255,255,0.05); padding: 40px; border-radius: 20px; width: 100%; max-width: 500px;
            border: 1px solid rgba(212,175,55,0.2);
        }
        
        h2 { font-family: 'Playfair Display', serif; color: #D4AF37; margin-bottom: 30px; text-align: center; }
        
        label { display: block; margin-bottom: 8px; font-size: 14px; color: #ccc; }
        input, textarea, select {
            width: 100%; padding: 12px; background: #222; border: 1px solid #444; color: #fff; border-radius: 8px; margin-bottom: 20px;
        }
        input:focus, textarea:focus, select:focus { border-color: #D4AF37; outline: none; }
        
        button {
            width: 100%; padding: 15px; background: linear-gradient(135deg, #D4AF37, #B8860B);
            border: none; color: #fff; font-weight: 600; border-radius: 8px; cursor: pointer;
        }
        .msg { text-align: center; margin-bottom: 20px; color: #4ade80; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #888; text-decoration: none; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>Add New Item</h2>

    <?php
    if(isset($_POST['save'])) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $desc = mysqli_real_escape_string($conn, $_POST['description']);
        $price = $_POST['price'];
        $cat = $_POST['category_id'];
        
        $img = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        // Simple check to ensure image is selected
        if($img) {
            move_uploaded_file($tmp, "../assets/images/$img");
            
            $query = "INSERT INTO menu (name, description, price, category_id, image, status) 
                      VALUES ('$name', '$desc', $price, $cat, '$img', 'Available')";
            
            if(mysqli_query($conn, $query)) {
                echo "<div class='msg'>✓ Item added successfully!</div>";
            } else {
                echo "<div class='msg' style='color:red;'>Error: " . mysqli_error($conn) . "</div>";
            }
        }
    }
    ?>

    <form method="post" enctype="multipart/form-data">
        <label>Item Name</label>
        <input type="text" name="name" required placeholder="e.g. Chocolate Cake">

        <label>Description</label>
        <textarea name="description" rows="3" placeholder="Ingredients, taste details..."></textarea>

        <label>Price (Rs)</label>
        <input type="number" name="price" required>

        <label>Category</label>
        <select name="category_id">
            <?php
            $cats = mysqli_query($conn, "SELECT * FROM categories");
            while($c = mysqli_fetch_assoc($cats)) {
                // FIXED: Changed $c['name'] to $c['category_name']
                echo "<option value='{$c['id']}'>{$c['category_name']}</option>";
            }
            ?>
        </select>

        <label>Item Image</label>
        <input type="file" name="image" required style="padding: 10px; background: transparent; border: none;">

        <button name="save">Save Item</button>
    </form>
    
    <a href="menu_manage.php" class="back-link">Cancel & Go Back</a>
</div>

</body>
</html>