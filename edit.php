<?php
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: products.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM Products WHERE ProductID = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    exit('Product not found.');
}

$name = $product['ProductName'];
$price = $product['Price'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $image = $product['ProductImage'];

    if ($name === '' || mb_strlen($name) > 100) {
        $error = 'Enter a name of up to 100 characters.';
    } elseif (!is_numeric($price) || $price < 0) {
        $error = 'Enter a price of 0 or more.';
    } else {

        if (!empty($_FILES['image']['name'])) {
            $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($extension, $allowed)) {
                $error = 'Only JPG, JPEG, PNG and GIF images are allowed.';
            } elseif ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                $error = 'Image upload failed.';
            } else {
                $image = uniqid() . '.' . $extension;
                move_uploaded_file(
                    $_FILES['image']['tmp_name'],
                    'uploads/' . $image
                );
            }
        }

        if ($error === '') {
            $stmt = $pdo->prepare(
                'UPDATE Products SET ProductName = ?, Price = ?, ProductImage = ?
                 WHERE ProductID = ?'
            );

            $stmt->execute([$name, $price, $image, $id]);

            if ($image !== $product['ProductImage'] && $product['ProductImage']) {
                if (file_exists('uploads/' . $product['ProductImage'])) {
                    unlink('uploads/' . $product['ProductImage']);
                }
            }

            header('Location: products.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Edit product</title>
</head>

<body>
    <h1>Edit product</h1>

    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <p>Name: <input type="text" name="name" value="<?= htmlspecialchars($name) ?>"></p>

        <p>Price: <input type="text" name="price" value="<?= htmlspecialchars($price) ?>"></p>

        <p>Current image:</p>

        <?php if ($product['ProductImage']): ?>
            <img src="uploads/<?= htmlspecialchars($product['ProductImage']) ?>"
                alt="<?= htmlspecialchars($product['ProductName']) ?>" width="100">
        <?php else: ?>
            <p>No image uploaded.</p>
        <?php endif; ?>

        <p>Change image: <input type="file" name="image" accept="image/*"></p>

        <button type="submit">Save</button>
    </form>

    <p><a href="products.php">Back to products</a></p>
</body>

</html>