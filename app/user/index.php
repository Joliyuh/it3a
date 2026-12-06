
<?php
require '../../config/config.php';

requireRole('user');

// Place an order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_flower'])) {

    $tanomId = (int) ($_POST['tanom_id'] ?? 0);
    $userId = $_SESSION['user_id'];

    try {

        $pdo->beginTransaction();

        // Get flower details and lock the record
        $check = $pdo->prepare("
            SELECT tanom_price, tanom_stock
            FROM tanom
            WHERE tanom_id = ?
            FOR UPDATE
        ");

        $check->execute([$tanomId]);
        $flower = $check->fetch(PDO::FETCH_ASSOC);

        // Check if flower exists and has available stock
        if (!$flower || $flower['tanom_stock'] <= 0 || $flower['tanom_price'] <= 0) {

            $pdo->rollBack();

            header('Location: index.php?ordered=outofstock');
            exit;
        }

        // Get flower price
        $total = $flower['tanom_price'];

        // Deduct one stock
        $update = $pdo->prepare("
            UPDATE tanom
            SET tanom_stock = tanom_stock - 1
            WHERE tanom_id = ?
        ");

        $update->execute([$tanomId]);

        // Insert order
        $insert = $pdo->prepare("
            INSERT INTO orders
            (tanom_id, user_id, order_quantity, order_total)
            VALUES (?, ?, 1, ?)
        ");

        $insert->execute([
            $tanomId,
            $userId,
            $total
        ]);

        $pdo->commit();

        header('Location: index.php?ordered=success');
        exit;

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log("Order Error: " . $e->getMessage());

        header('Location: index.php?ordered=failed');
        exit;
    }
}


// Fetch available flowers
$stmt = $pdo->query("
    SELECT *
    FROM tanom
    ORDER BY tanom_name ASC
");

$flowers = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Flower Catalog | Bulak ni Mama</title>
</head>

<body>

    <h1>Welcome to Bulak ni Mama!</h1>

    <p>Your little place for beautiful flowers.</p>

    <nav>
        <a href="index.php">Flower Catalog</a> |
        <a href="orders.php">My Orders</a>
    </nav>

    <hr>

    <a href="<?= htmlspecialchars(rtrim(BASE_URL, '/') . '/auth/signout.php') ?>">
        Sign Out
    </a>

    <hr>

    <!-- ORDER NOTIFICATION -->

    <?php if (isset($_GET['ordered'])): ?>

        <?php if ($_GET['ordered'] === 'success'): ?>

            <p style="color: green;">
                Your flower order has been placed successfully!
            </p>

        <?php elseif ($_GET['ordered'] === 'outofstock'): ?>

            <p style="color: red;">
                Sorry! This flower is out of stock or its price is not yet available.
            </p>

        <?php else: ?>

            <p style="color: red;">
                Unable to place your order. Please try again.
            </p>

        <?php endif; ?>

    <?php endif; ?>


    <!-- AVAILABLE FLOWERS -->

    <h2>Available Flowers</h2>

    <?php if (empty($flowers)): ?>

        <p>No flowers available yet.</p>

    <?php else: ?>

        <table border="1" cellpadding="8">

            <thead>
                <tr>
                    <th>Flower ID</th>
                    <th>Flower Name</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Available Stock</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($flowers as $flower): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($flower['tanom_id']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($flower['tanom_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($flower['tanom_category']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($flower['tanom_description'] ?? 'No description available') ?>
                        </td>

                        <td>
                            ₱<?= number_format((float)$flower['tanom_price'], 2) ?>
                        </td>

                        <td>

                            <?php if ((int)$flower['tanom_stock'] > 0): ?>

                                <?= (int)$flower['tanom_stock'] ?>

                            <?php else: ?>

                                <span style="color: red;">
                                    Out of Stock
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <form method="POST"
                                  onsubmit="return confirm('Do you want to order this flower?');">

                                <input
                                    type="hidden"
                                    name="tanom_id"
                                    value="<?= (int)$flower['tanom_id'] ?>"
                                >

                                <button
                                    type="submit"
                                    name="order_flower"
                                    value="1"
                                    <?= ((int)$flower['tanom_stock'] <= 0 || (float)$flower['tanom_price'] <= 0) ? 'disabled' : '' ?>
                                >

                                    <?= (int)$flower['tanom_stock'] <= 0
                                        ? 'Out of Stock'
                                        : ((float)$flower['tanom_price'] <= 0
                                            ? 'Price Unavailable'
                                            : 'Order Now') ?>

                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</body>
</html>
