<?php
include 'db.php';

// 强制登录检查
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$max_capacity = 8; // 桌子最大容量限制

// --- CRUD: Create (新增预约) ---
if (isset($_POST['add_booking'])) {
    $guests = (int)$_POST['guests'];
    $table_num = (int)$_POST['table_num'];
    $time = $_POST['booking_time'];

    if ($guests > $max_capacity) {
        $error_msg = "Sorry, due to table size restrictions, each table can accommodate $max_capacity people";
    } else {
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, table_num, guests, booking_time) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $user_id, $table_num, $guests, $time);
        $stmt->execute();
        $success_msg = "Booking Successfully!";
    }
}

// --- CRUD: Delete (删除预约) ---
if (isset($_GET['delete'])) {
    $bid = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $bid, $user_id);
    $stmt->execute();
    header("Location: index.php"); // 刷新页面
}

// --- CRUD: Read (读取个人预约记录) ---
$query = "SELECT * FROM bookings WHERE user_id = $user_id ORDER BY booking_time ASC";
$my_bookings = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section { background: #f8f9fa; padding: 60px 0; border-bottom: 1px solid #dee2e6; }
        .menu-card img { height: 200px; object-fit: cover; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Delicious RMS</a>
        <div class="ms-auto text-white">
            Welcome, <strong><?php echo $_SESSION['username']; ?></strong> | 
            <a href="logout.php" class="btn btn-outline-danger btn-sm ms-2">logout</a>
        </div>
    </div>
</nav>

<header class="hero-section text-center">
    <div class="container">
        <h1 class="display-4">Welcome to Little Lemon Restaurant</h1>
        <p class="lead text-muted">Since 2026, we're commited to perfectly blending traditional craftsmanship with modern tastes.</p>
    </div>
</header>

<div class="container my-5">
    
    <h3 class="mb-4 text-primary">Recomended Menu(Order Menu)</h3>
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Dish 1</h5>
                    <p class="card-text text-muted">Info Info Info</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">$25.00</span>
                        <button class="btn btn-sm btn-success">Order</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Dish 2</h5>
                    <p class="card-text text-muted">Info Info Info</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">$18.00</span>
                        <button class="btn btn-sm btn-success">Order</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <div class="row">
        <div class="col-lg-4">
            <div class="card border-primary shadow mb-4">
                <div class="card-header bg-primary text-white">Booking Now</div>
                <div class="card-body">
                    <?php if(isset($error_msg)): ?>
                        <div class="alert alert-danger small"><?php echo $error_msg; ?></div>
                    <?php endif; ?>
                    <?php if(isset($success_msg)): ?>
                        <div class="alert alert-success small"><?php echo $success_msg; ?></div>
                    <?php endif; ?>
                    
                    <form action="index.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label small">Table Num</label>
                            <input type="number" name="table_num" class="form-control" placeholder="1-20" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Guest (Maximum: <?php echo $max_capacity; ?>)</label>
                            <input type="number" name="guests" class="form-control" required min="1">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Dining Time</label>
                            <input type="datetime-local" name="booking_time" class="form-control" required>
                        </div>
                        <button type="submit" name="add_booking" class="btn btn-primary w-100">Submit Booking</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <h4 class="mb-3">My Booking Records</h4>
            <div class="table-responsive bg-white shadow-sm p-3 rounded">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Booking Mo.</th>
                            <th>Table Num</th>
                            <th>Quest</th>
                            <th>Booking Time</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($my_bookings->num_rows > 0): ?>
                            <?php while($row = $my_bookings->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td><?php echo $row['table_num']; ?>Table Num</td>
                                <td>
                                    <span class="badge bg-info text-dark"><?php echo $row['guests']; ?>Guests</span>
                                </td>
                                <td><?php echo date('Y-m-d H:i', strtotime($row['booking_time'])); ?></td>
                                <td>
                                    <a href="index.php?delete=<?php echo $row['id']; ?>" 
                                       class="btn btn-outline-danger btn-sm" 
                                       onclick="return confirm('Are you sure want to cancel booking?')">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center text-muted">No Booking Results</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>