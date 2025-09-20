<?php
include 'db.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
$user = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];

    $updateQuery = "UPDATE users SET name='$name', email='$email' WHERE id=$id";
    if (mysqli_query($conn, $updateQuery)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>
    <h2>Edit User</h2>
    <form method="POST">
        Nama: <input type="text" name="name" value="<?= $user['name'] ?>" required><br><br>
        Email: <input type="email" name="email" value="<?= $user['email'] ?>" required><br><br>
        <button type="submit" name="update">Update</button>
    </form>
    <br>
    <a href="index.php">Kembali ke List</a>
</body>
</html>
