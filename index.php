
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'dbconnection.php';

$selectSQL = "SELECT id, full_name, email, username, profile_picture
              FROM usertable
              ORDER BY created_at DESC
              LIMIT 5";

$stmt = $dbconnection->prepare($selectSQL);
$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count total users
$countSQL = "SELECT COUNT(*) FROM usertable";

$countStmt = $dbconnection->prepare($countSQL);
$countStmt->execute();

$totalUsers = $countStmt->fetchColumn();

include 'header.php';
?>

<!-- Sidebar -->
<aside class="sidebar">

    <nav>
        <a href="index.php" class="nav-link active">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Dashboard</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fa-solid fa-users"></i>
            <span>Manage Users</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fa-solid fa-book-open"></i>
            <span>Manage Course</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fa-solid fa-chalkboard-user"></i>
            <span>Teacher</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fa-solid fa-calendar-check"></i>
            <span>Attendance</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fa-solid fa-book"></i>
            <span>Library</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Analytics</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fa-solid fa-wallet"></i>
            <span>Finance</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fa-solid fa-bell"></i>
            <span>Notifications</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fa-solid fa-circle-user"></i>
            <span>Profile</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fa-solid fa-gear"></i>
            <span>Settings</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fa-solid fa-circle-question"></i>
            <span>Help</span>
        </a>

        <a href="logout.php" class="nav-link">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </a>
    </nav>

</aside>

<!-- Main Content -->
<main class="main-content">

    <div class="content-header">
        <h1>Dashboard</h1>

        <div class="action-buttons">
            <a href="../signup.php" class="btn btn-primary">
    <i class="fa-solid fa-user-plus"></i>
    Add User
</a>

            <button class="btn btn-info">
                <i class="fa-solid fa-chalkboard-user"></i>
                Add Teacher
            </button>

            <button class="btn btn-success">
                <i class="fa-solid fa-book"></i>
                Add Course
            </button>

            <button class="btn btn-secondary">
                <i class="fa-solid fa-users"></i>
                Display Users
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-container">

        <div class="stat-card users-card">
    <div class="stat-info">
        <h3>Total Users</h3>
        <p><?php echo $totalUsers; ?></p>
    </div>
    <i class="fa-solid fa-users"></i>
</div>

        <div class="stat-card teachers-card">
            <div class="stat-info">
                <h3>Total Teachers</h3>
                <p>1</p>
            </div>
            <i class="fa-solid fa-chalkboard-user"></i>
        </div>

        <div class="stat-card courses-card">
            <div class="stat-info">
                <h3>Total Courses</h3>
                <p>3</p>
            </div>
            <i class="fa-solid fa-book-open"></i>
        </div>

    </div>

    <!-- Recent Users -->
    <div class="recent-users">

        <h2>Recent Users</h2>

        <div class="table-container">

            <table class="users-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Username</th>
                        <th>Profile Picture</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($users as $index => $user): ?>

                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td>
    <?php if (!empty($user['profile_picture'])): ?>

        <img
            src="../images/<?php echo htmlspecialchars($user['profile_picture']); ?>"
            alt="Profile Picture"
            class="user-table-image"
        >

    <?php else: ?>

        <i class="fa-solid fa-user"></i>
        No picture

    <?php endif; ?>
</td>
                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="5">No users found.</td>
                        </tr>
                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</main>

<?php include 'footer.php'; ?>
