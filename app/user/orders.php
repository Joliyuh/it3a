
<?php
require '../../config/config.php';

// Only customers can access this page
requireRole('user');

// Fetch orders of the logged-in customer
$stmt = $pdo->prepare("
    SELECT
        o.order_id,
        o.order_date,
        o.delivery_date,
        t.tanom_name,
        t.tanom_category
    FROM orders o
    JOIN tanom t ON o.tanom_id = t.tanom_id
    WHERE o.user_id = ?
    ORDER BY o.order_id DESC
");

$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders - Bulak ni Mama</title>
</head>

<body>

    <h1>My Orders</h1>

    <p>View and track your flower orders here.</p>

    <a href="<?= htmlspecialchars(rtrim(BASE_URL, '/') . '/auth/signout.php') ?>">
        Sign Out
    </a>

    <hr>

    <!-- USER NAVIGATION -->

    <nav>
        <a href="index.php">Flower Catalog</a> |
        <a href="orders.php">My Orders</a>
    </nav>

    <hr>

    <h2>My Order History</h2>

    <?php if (empty($orders)): ?>

        <p>You haven't placed any orders yet.</p>

        <a href="index.php">Browse Flowers</a>

    <?php else: ?>

        <table border="1" cellpadding="8">

            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Flower Name</th>
                    <th>Category</th>
                    <th>Order Date</th>
                    <th>Delivery Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($orders as $order): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($order['order_id']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['tanom_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['tanom_category']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['order_date']) ?>
                        </td>

                        <td>
                            <?= $order['delivery_date']
                                ? htmlspecialchars($order['delivery_date'])
                                : 'Not Delivered' ?>
                        </td>

                        <td>
                            <?= $order['delivery_date']
                                ? 'Delivered'
                                : 'Pending' ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</body>
</html>
