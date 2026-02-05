<?php

include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$user_id = $_SESSION['user_id'];
$max_capacity = 8; // 最大人数限制

// --- CREATE: 新增预约 ---
if (isset($_POST['add_booking'])) {
    $guests = (int)$_POST['guests'];
    $table_num = (int)$_POST['table_num'];
    $time = $_POST['booking_time'];

    if ($guests > $max_capacity) {
        $error = "Sorry, each table can't be over $max_capacity people!";
    } else {
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, table_num, guests, booking_time) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $user_id, $table_num, $guests, $time);
        $stmt->execute();
    }
}

// --- DELETE: 删除预约 ---
if (isset($_GET['delete'])) {
    $bid = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $bid, $user_id);
    $stmt->execute();
    header("Location: bookings.php");
}

// --- READ: 获取预约 ---
$sql = "SELECT * FROM bookings WHERE user_id = $user_id";
$my_bookings = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="zh">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Booking Management</title>
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Little Lemon Restaurant</a>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm p-4">
                <h4>Booking Online</h4>
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label>Table No.</label>
                        <input type="number" name="table_num" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Qeust (Max: <?= $max_capacity ?>)</label>
                        <input type="number" name="guests" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Time</label>
                        <input type="datetime-local" name="booking_time" class="form-control" required>
                    </div>
                    <button type="submit" name="add_booking" class="btn btn-primary w-100">Confirm Booking</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm p-4">
                <h4>My Booking Record</h4>
                <table class="table table-hover mt-3">
                    <thead>
                        <tr>
                            <th>Table Num</th>
                            <th>guests</th>
                            <th>Time</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($my_bookings as $b): ?>
                        <tr>
                            <td><?= $b['table_num'] ?>Table Num</td>
                            <td><?= $b['guests'] ?>人</td>
                            <td><?= $b['booking_time'] ?></td>
                            <td>
                                <a href="?delete=<?= $b['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('确定取消？')">取消</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</html>