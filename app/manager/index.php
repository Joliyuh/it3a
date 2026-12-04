<?php
require '../../config/config.php';

// Only managers can access this page
requireRole('manager');

// Current section and action
$section = $_GET['section'] ?? 'users';
$action = $_GET['action'] ?? '';

// Allowed sections
if (!in_array($section, ['users', 'tanom', 'orders'], true)) {
    $section = 'users';
}

// Alert helper
function setAlert($message) {
    $_SESSION['alert'] = $message;
}

// Redirect helper
function redirectToSection($section) {
    header("Location: index.php?section=" . urlencode($section));
    exit;
}

// =====================================
// USERS
// =====================================

// Fetch Users
if ($section === 'users') {

    $stmt = $pdo->query("
        SELECT *
       user_id,
       user_email,
       user_username,
       user_role,
       user_created_at,
       user_updated_at
    FROM users
    ORDER BY user_id DESC
    ");

    $users = $stmt->fetchAll();
}

// Create User
if ($section === 'users' && $action === 'create') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = trim($_POST['user_email'] ?? '');
        $username = trim($_POST['user_username'] ?? '');
        $password = $_POST['user_password'] ?? '';
        $role = $_POST['user_role'] ?? 'user';

        if (!in_array($role, ['manager', 'user'], true)) {
            $role = 'user';
        }

        if ($email !== '' && $username !== '' && $password !== '') {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO users (
                    user_email,
                    user_username,
                    user_password,
                    user_role
                )
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $email,
                $username,
                $hashedPassword,
                $role
            ]);

            setAlert('User Saved Successfully');
            redirectToSection('users');
        } else {
            setAlert('Please fill in email, username, and password.');
        }
    }
}


// Update User
if ($section === 'users' && $action === 'update') {

    $userId = (int) ($_GET['id'] ?? 0);

    $stmt = $pdo->prepare("
        SELECT 
            user_id,
            user_email,
            user_username,
            user_role,
        FROM users
        WHERE user_id = ?
    ");

    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user) {
        setAlert('User not found.');
        redirectToSection('users');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = trim($_POST['user_email'] ?? '');
        $username = trim($_POST['user_username'] ?? '');
        $lastName = trim($_POST['user_password'] ?? '');
        $course = trim($_POST['user_role'] ?? 'user');

        if (!in_array($role, ['manager', 'user'], true)) {
            $role = 'user';
        }

        if ($email !== '' && $username !== '') {

            if ($password !== '' && $username !== '') {
                $hashedpassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                UPDATE users
                SET
                    user_email = ?,
                    user_username = ?,
                    user_password = ?,
                    user_role = ?
                WHERE user_id = ?
            ");

            $stmt->execute([
                $email,
                $username,
                $hashedpassword,
                $role,
                $userId
            ]);
        }else{
            $stmt = $pdo->prepare("
                UPDATE users
                SET 
                    user_email = ?,
                    user_username = ?,
                    user_role = ?
                WHERE user_id = ?
                
         ");
         $stmt->execute([
            $email,
            $username,
            $role,
            $userId
        ]);
        }

            setAlert('User Updated Successfully');
            redirectToSection('users');
    }else{
        setAlert('Please fill in email and username.');
    }
        
    }
}

// =====================================
// TANOM
// =====================================

// Fetch Tanom
if ($section === 'tanom') {

    $stmt = $pdo->query("
        SELECT *
        FROM tanom
        ORDER BY tanom_id DESC
    ");

    $tanomList = $stmt->fetchAll();
}

// Create Tanom
if ($section === 'tanom' && $action === 'create') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $tanomName = trim($_POST['tanom_name'] ?? '');
        $tanomCategory = trim($_POST['tanom_category'] ?? '');
        
        if ($tanomName !== '' && $tanomCategory !== '') {

            $stmt = $pdo->prepare("
                INSERT INTO tanom (
                    tanom_name,
                    tanom_category
                )
                VALUES (?, ?)
            ");

            $stmt->execute([
                $tanomName,
                $tanomCategory
            ]);

            setAlert('Tanom Saved Successfully');
            redirectToSection('tanom');
        } else {
            setAlert('Please fill in tanom name and category.');
        }
    }
}

// Update Tanom
if ($section === 'tanom' && $action === 'update') {

    $tanomId = (int) ($_GET['id'] ?? 0);

    $stmt = $pdo->prepare("
        SELECT *
        FROM tanom
        WHERE tanom_id = ?
    ");

    $stmt->execute([$tanomId]);
    $tanom = $stmt->fetch();

    if (!$tanomItem) {
        setAlert('Tanom not found.');
        redirectToSection('tanom');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $tanomName = trim($_POST['tanom_name'] ?? '');
        $tanomCategory = trim($_POST['tanom_category'] ?? '');
        
        if ($tanomName !== '' && $tanomCategory !== '') {

            $stmt = $pdo->prepare("
                UPDATE tanom
                SET
                    tanom_name = ?,
                    tanom_category = ?
                WHERE tanom_id = ?
            ");

            $stmt->execute([
                $tanomName,
                $tanomCategory,
                $tanomId
            ]);

            setAlert('Tanom Updated Successfully');
            redirectToSection('tanom');
        } else{
            setAlert('Please fill in tanom name and category.');
        }
    }
}

// =====================================
// ORDERS
// =====================================

if ($section === 'orders') {

    // Fetch Users for dropdown
    $stmt = $pdo->query("
        SELECT
            user_id,
            user_username,
            user_email
        FROM users
        ORDER BY user_username, user_email
    ");

    $students = $stmt->fetchAll();

    // Fetch Tanom for dropdown
    $stmt = $pdo->query("
        SELECT
            tanom_id,
            tanom_name,
            tanom_category
        FROM tanom
        ORDER BY tanom_name
    ");

    $tanomList = $stmt->fetchAll();

    // Fetch Order Records
    $stmt = $pdo->query("
        SELECT
            o.order_id,
            o.order_date,
            o.delivery_date,
            u.user_username,
            u.user_email
            t.tanom_name,
            t.tanom_category
        FROM orders o
        JOIN users u ON o.user_id = u.user_id
        JOIN tanom t ON o.tanom_id = t.tanom_id
        ORDER BY o.order_id DESC
    ");

    $orders = $stmt->fetchAll();
}

// Create Order
if ($section === 'orders' && $action === 'create') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $userId = (int) ($_POST['user_id'] ?? 0);
        $tanomId = (int) ($_POST['tanom_id'] ?? 0);

        if ($userId > 0 && $tanomId > 0) {

        $stmt = $pdo->prepare("
            INSERT INTO orders (
                user_id,
                tanom_id
                )
                VALUES (?, ?)
            ");

            $stmt->execute([
                $userId,
                $tanomId
            ]);

            setAlert('Order created successfully.');
        }else {
            
            setAlert('Please select a user and tanom.');
        }

        redirectToSection('orders');      
    }
}

// Mark Order as Delivered
if ($section === 'orders' && $action === 'deliver') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $orderId = (int) ($_POST['id'] ?? 0);

        $stmt = $pdo->prepare("
            UPDATE orders
            SET delivery_date = CURRENT_TIMESTAMP
            WHERE order_id = ?
            AND delivery_date IS NULL
        ");

        $stmt->execute([$orderId]);

        if ($stmt->rowCount() > 0) {
            setAlert('Order marked as delivered successfully.');
        } else {
            setAlert('Order not found or already delivered.');
        }

        redirectToSection('orders');
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager - Tanom ni mama</title>
</head>

<body>

    <h1>Hello Manager</h1>

    <a href="<?= htmlspecialchars(rtrim(BASE_URL, '/') . '/auth/signout.php') ?>">
        Sign Out
    </a>

    <hr>

    <h2>Tanom ni mama</h2>

    <nav>
        <a href="index.php?section=users">Users</a> |
        <a href="index.php?section=tanom">Tanom</a> |
        <a href="index.php?section=orders">Orders</a>
    </nav>

    <hr>

    <!-- =====================================
         USERS SECTION
    ====================================== -->

    <?php if ($section === 'users'): ?>

        <h1>Users</h1>

        <p>
            <a href="index.php?section=users&action=create">
                Add User
            </a>
        </p>

        <?php if ($action === 'create'): ?>

            <h2>Add User</h2>

            <form method="POST">

                <p>
                    <label>Email</label><br>
                    <input
                        type="email"
                        name="user_email"
                        maxlength="50"
                        required
                    >
                </p>

                <p>
                    <label>Last Name</label><br>
                    <input
                        type="text"
                        name="user_username"
                        maxlength="50"
                        required
                    >
                </p>

                <p>
                    <label>Password</label><br>
                    <input
                        type="password"
                        name="user_password"
                        required
                    >
                </p>

                <p>
                    <label>Role</label><br>
                    <select name="user_role" required>
                        <option value="user">User</option>
                        <option value="manager">Manager</option>
                    </select>
                </p>

                <button type="submit">Save</button>

                <a href="index.php?section=users">
                    Cancel
                </a>

            </form>

        <?php elseif ($action === 'update'): ?>

            <h2>Update User</h2>

            <form method="POST">

                <p>
                    <label>Email</label><br>
                    <input
                        type="email"
                        name="user_email"
                        maxlength="50"
                        value="<?= htmlspecialchars($user['user_email']) ?>"
                        required
                    >
                </p>

                <p>
                    <label>Username</label><br>
                    <input
                        type="text"
                        name="user_username"
                        maxlength="50"
                        value="<?= htmlspecialchars($user['user_username']) ?>"
                        required
                    >
                </p>

                <p>
                    <label>New Password (leave blank to keep current)</label><br>
                    <input
                        type="password"
                        name="user_password"
                    >
                </p>

                <p>
                    <label>Role</label><br>
                    <select name="user_role" required>
                        <option value="user" <?= $user['user_role'] === 'user' ? 'selected' : '' ?>>User</option>
                        <option value="manager" <?= $user['user_role'] === 'manager' ? 'selected' : '' ?>>Manager</option>
                    </select>
                </p>

                <button type="submit">Update</button>

                <a href="index.php?section=students">
                    Cancel
                </a>

            </form>

        <?php else: ?>

            <table border="1" cellpadding="5">

                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Email</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($users as $u): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($u['user_id']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($u['user_email']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($u['user_username']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($u['user_role']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($u['user_created_at']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($u['user_updated_at']) ?>
                            </td>

                            <td>
                                <a href="index.php?section=users&action=update&id=<?= $u['user_id'] ?>">
                                    Edit
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php endif; ?>

    <?php endif; ?>


    <!-- =====================================
         BOOKS SECTION
    ====================================== -->

    <?php if ($section === 'books'): ?>

        <h1>Books</h1>

        <p>
            <a href="index.php?section=books&action=create">
                Add Book
            </a>
        </p>

        <?php if ($action === 'create'): ?>

            <h2>Add Book</h2>

            <form method="POST">

                <p>
                    <label>Title</label><br>
                    <input
                        type="text"
                        name="book_title"
                        required
                    >
                </p>

                <p>
                    <label>Author</label><br>
                    <input
                        type="text"
                        name="book_author"
                        required
                    >
                </p>

                <p>
                    <label>Category</label><br>
                    <input
                        type="text"
                        name="book_category"
                        required
                    >
                </p>

                <button type="submit">Save</button>

                <a href="index.php?section=books">
                    Cancel
                </a>

            </form>

        <?php elseif ($action === 'update'): ?>

            <h2>Update Book</h2>

            <form method="POST">

                <p>
                    <label>Title</label><br>
                    <input
                        type="text"
                        name="book_title"
                        value="<?= htmlspecialchars($book['book_title']) ?>"
                        required
                    >
                </p>

                <p>
                    <label>Author</label><br>
                    <input
                        type="text"
                        name="book_author"
                        value="<?= htmlspecialchars($book['book_author']) ?>"
                        required
                    >
                </p>

                <p>
                    <label>Category</label><br>
                    <input
                        type="text"
                        name="book_category"
                        value="<?= htmlspecialchars($book['book_category']) ?>"
                        required
                    >
                </p>

                <button type="submit">Update</button>

                <a href="index.php?section=books">
                    Cancel
                </a>

            </form>

        <?php else: ?>

            <table border="1" cellpadding="5">

                <thead>
                    <tr>
                        <th>Book ID</th>
                        <th>Book Title</th>
                        <th>Book Author</th>
                        <th>Book Category</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($books as $book): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($book['book_id']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($book['book_title']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($book['book_author']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($book['book_category']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($book['book_created_at']) ?>
                            </td>

                            <td>
                                <a href="index.php?section=books&action=update&id=<?= $book['book_id'] ?>">
                                    Edit
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php endif; ?>

    <?php endif; ?>


    <!-- =====================================
         BORROW SECTION
    ====================================== -->

    <?php if ($section === 'borrow'): ?>

        <h1>Borrow</h1>

        <p>
            <a href="index.php?section=borrow&action=create">
                Borrow a Book
            </a>
        </p>

        <?php if ($action === 'create'): ?>

            <h3>Borrow a Book</h3>

            <form method="POST">

                <p>
                    <label>Student:</label><br>

                    <select name="student_id" required>

                        <option value="">
                            -- Select Student --
                        </option>

                        <?php foreach ($students as $student): ?>

                            <option value="<?= $student['student_id'] ?>">

                                <?= htmlspecialchars(
                                    $student['student_first_name'] . ' ' .
                                    $student['student_last_name']
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </p>

                <p>
                    <label>Book:</label><br>

                    <select name="book_id" required>

                        <option value="">
                            -- Select Book --
                        </option>

                        <?php foreach ($books as $book): ?>

                            <option value="<?= $book['book_id'] ?>">

                                <?= htmlspecialchars(
                                    $book['book_title'] . ' - ' .
                                    $book['book_author']
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </p>

                <button type="submit">
                    Borrow
                </button>

                <a href="index.php?section=borrow">
                    Cancel
                </a>

            </form>

        <?php endif; ?>


        <h2>Borrow Records</h2>

        <table border="1" cellpadding="5">

            <thead>
                <tr>
                    <th>Borrow ID</th>
                    <th>Student Name</th>
                    <th>Book Title</th>
                    <th>Book Author</th>
                    <th>Created At</th>
                    <th>Returned At</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($borrows as $borrow): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($borrow['borrow_id']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $borrow['student_first_name'] . ' ' .
                                $borrow['student_last_name']
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($borrow['book_title']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($borrow['book_author']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($borrow['borrow_date']) ?>
                        </td>

                        <td>

                            <?php if ($borrow['borrow_return_date'] === null): ?>

                                Not Returned

                            <?php else: ?>

                                <?= htmlspecialchars($borrow['borrow_return_date']) ?>

                            <?php endif; ?>

                        </td>

                        <td>

                            <?php if ($borrow['borrow_return_date']): ?>

                                Returned

                            <?php else: ?>

                                Borrowed

                            <?php endif; ?>

                        </td>

                        <td>

                            <?php if (!$borrow['borrow_return_date']): ?>

                                <form
                                    method="POST"
                                    action="index.php?section=borrow&action=return"
                                    onsubmit="return confirm('Mark this book as returned?');"
                                >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int) $borrow['borrow_id'] ?>"
                                    >

                                    <button type="submit">
                                        Return
                                    </button>

                                </form>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>


    <!-- =====================================
         ALERT MESSAGE
    ====================================== -->

    <?php if (isset($_SESSION['alert'])): ?>

        <script>
            alert(<?= json_encode($_SESSION['alert']) ?>);
        </script>

        <?php unset($_SESSION['alert']); ?>

    <?php endif; ?>

</body>
</html>