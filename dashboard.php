<?php
include "includes/auth.php";
include "includes/db.php";

// TOTAL MEMBERS
$totalMembers = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM members")
);

// ACTIVE MEMBERS
$activeMembers = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM members WHERE membership_status='Active'")
);

// INACTIVE MEMBERS
$inactiveMembers = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM members WHERE membership_status='Inactive'")
);

// ID ISSUED
$idIssued = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM members WHERE id_card_status='Issued'")
);

// RECENT MEMBERS
$recentMembers = mysqli_query($conn, "SELECT * FROM members ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial, sans-serif;
            background:#f4f7fc;
        }

        .container{
            margin-left:240px;
            padding:30px;
        }

        /* TOP BAR */
        .top-bar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
        }

        .top-bar h1{
            color:#2f5d50;
        }

        .welcome-box{
            background:white;
            padding:12px 18px;
            border-radius:10px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
            font-weight:bold;
        }

        /* CARDS */
        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-bottom:30px;
        }

        .card{
            background:white;
            border-radius:15px;
            padding:25px;
            position:relative;
            overflow:hidden;
            box-shadow:0 10px 20px rgba(0,0,0,0.08);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .card i{
            font-size:45px;
            position:absolute;
            right:20px;
            top:20px;
            opacity:0.2;
        }

        .card h2{
            font-size:35px;
            margin-bottom:10px;
        }

        .card p{
            font-size:16px;
            color:#555;
        }

        .blue{
            border-left:6px solid #2f5d50;
        }

        .green{
            border-left:6px solid green;
        }

        .red{
            border-left:6px solid red;
        }

        .orange{
            border-left:6px solid orange;
        }

        /* RECENT TABLE */
        .table-card{
            background:white;
            border-radius:15px;
            padding:20px;
            box-shadow:0 10px 20px rgba(0,0,0,0.08);
        }

        .table-title{
            margin-bottom:20px;
            color:#2f5d50;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th, td{
            padding:15px;
            border-bottom:1px solid #eee;
            text-align:left;
        }

        th{
            background:#2f5d50;
            color:white;
        }

        td img{
            width:50px;
            height:50px;
            border-radius:50%;
            object-fit:cover;
        }

        .status{
            padding:5px 10px;
            border-radius:20px;
            color:white;
            font-size:12px;
            font-weight:bold;
        }

        .active{
            background:green;
        }

        .inactive{
            background:red;
        }

        /* QUICK ACTIONS */
        .quick-actions{
            margin-top:30px;
            display:flex;
            gap:15px;
            flex-wrap:wrap;
        }

        .action-btn{
            background:#2f5d50;
            color:white;
            padding:14px 20px;
            border-radius:10px;
            text-decoration:none;
            transition:0.3s;
            font-weight:bold;
        }

        .action-btn:hover{
            background:#244d42;
        }

        /* MOBILE */
        @media(max-width:768px){

            .container{
                margin-left:0;
                padding:15px;
            }

            .top-bar{
                flex-direction:column;
                align-items:flex-start;
                gap:10px;
            }

            table{
                font-size:13px;
            }

        }

    </style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="container">

    <!-- TOP BAR -->
    <div class="top-bar">

        <h1>
            <i class="fa-solid fa-chart-line"></i>
            Dashboard
        </h1>

        <div class="welcome-box">
            Welcome Admin 👋
        </div>

    </div>

    <!-- CARDS -->
    <div class="cards">

        <!-- TOTAL -->
        <div class="card blue">

            <i class="fa-solid fa-users"></i>

            <h2><?php echo $totalMembers; ?></h2>

            <p>Total Members</p>

        </div>

        <!-- ACTIVE -->
        <div class="card green">

            <i class="fa-solid fa-user-check"></i>

            <h2><?php echo $activeMembers; ?></h2>

            <p>Active Members</p>

        </div>

        <!-- INACTIVE -->
        <div class="card red">

            <i class="fa-solid fa-user-xmark"></i>

            <h2><?php echo $inactiveMembers; ?></h2>

            <p>Inactive Members</p>

        </div>

        <!-- ID ISSUED -->
        <div class="card orange">

            <i class="fa-solid fa-id-card"></i>

            <h2><?php echo $idIssued; ?></h2>

            <p>ID Cards Issued</p>

        </div>

    </div>

    <!-- RECENT MEMBERS -->
    <div class="table-card">

        <h2 class="table-title">
            Recent Registered Members
        </h2>

        <table>

            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Status</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($recentMembers)){ ?>

            <tr>

                <td>
                    <img src="uploads/members/<?php echo $row['image']; ?>"
                    onerror="this.src='https://via.placeholder.com/50';">
                </td>

                <td><?php echo $row['full_name']; ?></td>

                <td><?php echo $row['phone']; ?></td>

                <td>

                    <?php
                    if($row['membership_status']=="Active"){
                        echo "<span class='status active'>ACTIVE</span>";
                    } else {
                        echo "<span class='status inactive'>INACTIVE</span>";
                    }
                    ?>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

    <!-- QUICK ACTIONS -->
    <div class="quick-actions">

        <a href="add-member.php" class="action-btn">
            <i class="fa-solid fa-user-plus"></i>
            Register Member
        </a>

        <a href="members.php" class="action-btn">
            <i class="fa-solid fa-users"></i>
            View Members
        </a>

        <a href="executives.php" class="action-btn">
            <i class="fa-solid fa-user-tie"></i>
            Executives
        </a>

    </div>

</div>

</body>
</html>