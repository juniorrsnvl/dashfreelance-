<?php
session_start();
require_once __DIR__ . "/connect.php";

if (!isset($_SESSION['user_id'])) {
    echo "Please login first";
    exit();
}

if ($_SESSION['role'] != 'admin') {
    echo "Access denied";
    exit();
}

$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Manage Users</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: radial-gradient(circle at top, #111 0%, #000 70%);
            color: white;
            font-family: Arial, sans-serif;
        }

        .navbar {
            padding: 25px 8%;
            border-bottom: 1px solid #222;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #050505;
        }

        .logo {
            font-size: 30px;
            font-weight: bold;
        }

        .logo span {
            color: #2563EB;
        }

        .nav-links a {
            margin-left: 12px;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
        }

        .outline-btn {
            border: 1px solid white;
            color: white;
        }

        .blue-btn {
            background-color: #2563EB;
            color: white;
        }

        .white-btn {
            background-color: white;
            color: black;
        }

        .container {
            width: 90%;
            margin: 70px auto;
        }

        .page-title {
            text-align: center;
            margin-bottom: 45px;
        }

        .page-title h1 {
            font-size: 50px;
            margin-bottom: 10px;
        }

        .page-title p {
            color: #aaa;
        }

        .blue {
            color: #2563EB;
        }

        .table-box {
            background-color: #111;
            border: 1px solid #2a2a2a;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 0 30px rgba(37, 99, 235, 0.15);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #2563EB;
            color: white;
            padding: 18px;
            text-align: left;
            font-size: 18px;
        }

        td {
            padding: 18px;
            border-bottom: 1px solid #2a2a2a;
            color: #eee;
        }

        tr:hover {
            background-color: #181818;
        }

        .delete {
            color: #ff4d4d;
            font-weight: bold;
            text-decoration: none;
        }

        .role-link {
            color: #2563EB;
            font-weight: bold;
            text-decoration: none;
            margin-left: 8px;
        }

        .role-badge {
            padding: 7px 12px;
            border-radius: 20px;
            background-color: #222;
            color: white;
            border: 1px solid #333;
        }

        @media (max-width: 800px) {
            .navbar {
                flex-direction: column;
                gap: 20px;
            }

            table {
                font-size: 14px;
            }

            th, td {
                padding: 12px;
            }

            .page-title h1 {
                font-size: 36px;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <div class="logo">Dash<span>Freelance</span> Admin</div>

        <div class="nav-links">
            <a href="index.php" class="outline-btn">Home</a>
            <a href="view_gigs.php" class="outline-btn">View Gigs</a>
            <a href="post_gig.php" class="blue-btn">Post Gig</a>
            <a href="logout.php" class="white-btn">Logout</a>
        </div>
    </div>

    <div class="container">

        <div class="page-title">
            <h1>Manage <span class="blue">Users</span></h1>
            <p>Admin panel for role-based access control.</p>
        </div>

        <div class="table-box">

            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?php echo $row['user_id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>

                        <td>
                            <span class="role-badge">
                                <?php echo $row['role']; ?>
                            </span>
                        </td>

                        <td>
                            <a class="delete" href="delete_user.php?id=<?php echo $row['user_id']; ?>">
                                Delete
                            </a>

                            <a class="role-link" href="change_role.php?id=<?php echo $row['user_id']; ?>&role=client">
                                Client
                            </a>

                            <a class="role-link" href="change_role.php?id=<?php echo $row['user_id']; ?>&role=freelancer">
                                Freelancer
                            </a>

                            <a class="role-link" href="change_role.php?id=<?php echo $row['user_id']; ?>&role=admin">
                                Admin
                            </a>
                        </td>
                    </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</body>
</html>