<?php
include 'config.php';
session_start();

// ✅ CHECK LOGIN FIRST (NO AUTO ADMIN!)
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$user_role = $_SESSION['role'];
$user_name = $_SESSION['user_name'] ?? 'User';
$message = "";

// ✅ SIDEBAR FUNCTION
function renderSidebar($user_role = 'guest') {
    switch (strtolower($user_role)) {
        case 'admin':
            $btn_class = 'role-admin';
            $label = 'LMS Admin';
            break;
        case 'instructor':
            $btn_class = 'role-instructor';
            $label = 'Instructor';
            break;
        case 'student':
            $btn_class = 'role-student';
            $label = 'Student';
            break;
        default:
            $btn_class = 'role-guest';
            $label = 'Guest';
    }

    echo '
    <div class="sidebar">
        <h1>StudyLearn</h1>
        <a href="index.php">📚 Courses</a>
        <a href="#">👥 Students</a>
        <a href="#">📊 Analytics</a>
        <a href="#">⚙️ Settings</a>
        <div class="role-button '.$btn_class.'">'.$label.'</div>
    </div>
    ';
}

// ✅ ADMIN: UPDATE STATUS
if ($user_role == 'admin' && isset($_POST['change_status'])) {
    $uid = intval($_POST['user_id']);
    $new_status = $_POST['status'];

    $user_check = mysqli_query($conn, "SELECT role FROM users WHERE id='$uid'");
    $user_data = mysqli_fetch_assoc($user_check);

    if (in_array($user_data['role'], ['student','instructor'])) {
        mysqli_query($conn, "UPDATE users SET status='$new_status' WHERE id='$uid'");
        $message = "User status updated!";
    }
}

// ✅ ADMIN: FETCH USERS
if ($user_role == 'admin') {
    $users = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>StudyLearn Dashboard</title>

<style>
/* KEEP YOUR STYLE SAME */
</style>

</head>
<body>

<?php renderSidebar($user_role); ?>

<div class="main-content">

    <!-- ✅ WELCOME HEADER (OUTSIDE LOOP) -->
    <h1>Welcome, <?php echo $user_name; ?> 👋</h1>

    <?php if ($user_role == 'admin'): ?>
        <h2>Admin Dashboard</h2>
        <p>Manage users, courses, and system settings.</p>

    <?php elseif ($user_role == 'instructor'): ?>
        <h2>Instructor Dashboard</h2>
        <p>Manage your courses and students.</p>

    <?php elseif ($user_role == 'student'): ?>
        <h2>Student Dashboard</h2>
        <p>View your enrolled courses.</p>
    <?php endif; ?>

    <br>

    <div class="header-flex">
        <h2>Courses Management</h2>
        <div>
            <a href="add_courses.php" class="btn btn-primary">+ Create Course</a>
            <?php if ($user_role == 'admin'): ?>
                <a href="add_user.php" class="btn btn-user">+ Add User</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if(isset($message)) echo '<div class="message">'.$message.'</div>'; ?>

    <!-- ✅ ADMIN TABLE -->
    <?php if($user_role == 'admin'): ?>
    <div class="card">
        <h3 style="text-align:center;">User Management</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
            </tr>

            <?php while($user = mysqli_fetch_assoc($users)): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo $user['name']; ?></td>
                <td><?php echo $user['email']; ?></td>
                <td><?php echo ucfirst($user['role']); ?></td>
            </tr>
            <?php endwhile; ?>

        </table>
    </div>
    <?php endif; ?>

</div>

</body>
</html>