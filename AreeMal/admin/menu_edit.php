<?php
include("admin_auth.php");
include("../config/db.php");
$id = $_GET['id'];
$item = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM menu WHERE id=$id"));

if(isset($_POST['update'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $status = $_POST['status'];
    $category_id = $_POST['category_id'];

    if(!empty($_FILES['image']['name'])) {
        $img = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/$img");
        mysqli_query($conn, "UPDATE menu SET name='$name', description='$desc', price='$price', status='$status', category_id='$category_id', image='$img' WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE menu SET name='$name', description='$desc', price='$price', status='$status', category_id='$category_id' WHERE id=$id");
    }
    header("Location: menu_manage.php");
    exit;
}
$cats = mysqli_query($conn, "SELECT * FROM categories");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Item | Admin</title>
	<script src="../assets/cursor.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap');
        body { font-family: 'Inter', sans-serif; background: #1a1a1a; color: #fff; display: flex; justify-content: center; padding: 40px; }
        
        .form-card {
            background: rgba(255,255,255,0.05); padding: 40px; border-radius: 20px; width: 100%; max-width: 500px;
            border: 1px solid rgba(212,175,55,0.2);
        }
        h2 { font-family: 'Playfair Display', serif; color: #D4AF37; margin-bottom: 20px; text-align: center; }
        
        label { display: block; margin-bottom: 5px; color: #aaa; font-size: 13px; }
        input, textarea, select {
            width: 100%; padding: 12px; background: #222; border: 1px solid #444; color: #fff; border-radius: 8px; margin-bottom: 15px;
        }
        button {
            width: 100%; padding: 15px; background: linear-gradient(135deg, #D4AF37, #B8860B);
            border: none; color: #fff; font-weight: 600; border-radius: 8px; cursor: pointer; margin-top: 10px;
        }
        .current-img { display: block; margin: 10px auto; border-radius: 10px; border: 1px solid #555; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>Edit Menu Item</h2>

    <form method="post" enctype="multipart/form-data">
        <label>Name</label>
        <input type="text" name="name" value="<?= $item['name']; ?>" required>

        <label>Description</label>
        <textarea name="description" rows="3"><?= $item['description']; ?></textarea>

        <label>Price (Rs)</label>
        <input type="number" name="price" value="<?= $item['price']; ?>" required>

        <label>Category</label>
        <select name="category_id">
            <?php while($c = mysqli_fetch_assoc($cats)) { ?>
                <option value="<?= $c['id']; ?>" <?= $item['category_id'] == $c['id'] ? 'selected' : '' ?>>
                    <?= $c['category_name']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Status</label>
        <select name="status">
            <option value="Available" <?= $item['status']=='Available'?'selected':'' ?>>Available</option>
            <option value="Unavailable" <?= $item['status']=='Unavailable'?'selected':'' ?>>Unavailable</option>
        </select>

        <label style="text-align: center; margin-top: 10px;">Current Image</label>
        <img src="../assets/images/<?= $item['image']; ?>" width="100" class="current-img">

        <label>Change Image (Optional)</label>
        <input type="file" name="image" style="background: transparent; border: none;">

        <button name="update">Update Item</button>
    </form>
    
    <a href="menu_manage.php" style="display: block; text-align: center; margin-top: 20px; color: #888; text-decoration: none;">Cancel</a>
</div>

</body>
</html>