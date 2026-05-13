<?php
include "includes/auth.php";
include "includes/db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Members List</title>

    <style>
        body{
            font-family: Arial;
            margin:0;
            background:#f4f6f9;
        }

        .container{
            margin-left:240px;
            padding:20px;
        }

        .top-bar{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .search-box input{
            padding:10px;
            width:250px;
            border:1px solid #ccc;
            border-radius:6px;
        }

        .search-box button{
            padding:10px;
            background:#2f5d50;
            color:white;
            border:none;
            border-radius:6px;
            cursor:pointer;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            margin-top:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        th, td{
            padding:12px;
            border-bottom:1px solid #ddd;
            text-align:left;
        }

        th{
            background:#2f5d50;
            color:white;
        }

        img{
            width:50px;
            height:50px;
            border-radius:50%;
            object-fit:cover;
        }

        .btn{
            padding:5px 10px;
            border:none;
            border-radius:4px;
            cursor:pointer;
            text-decoration:none;
            color:white;
            font-size:13px;
        }

        .view{ background:green; }
        .edit{ background:orange; }
        .delete{ background:red; }

        .pagination a{
            margin:3px;
            padding:6px 12px;
            background:#2f5d50;
            color:white;
            text-decoration:none;
            border-radius:4px;
        }
    </style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="container">

<div class="top-bar">
    <h2>Members List</h2>

    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Search ID / Phone / Name">
        <button type="submit">Search</button>
    </form>
</div>

<?php

// PAGINATION SETTINGS
$limit = 10;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// SEARCH VALUE
$search = "";

// QUERY BUILDER
if(isset($_GET['search']) && $_GET['search'] != ""){

    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $query = "SELECT * FROM members 
              WHERE member_id LIKE '%$search%' 
              OR phone LIKE '%$search%' 
              OR full_name LIKE '%$search%' 
              LIMIT $start,$limit";

} else {

    $query = "SELECT * FROM members LIMIT $start,$limit";
}

$result = mysqli_query($conn, $query);

?>

<table>

<tr>
    <th>Image</th>
    <th>Name</th>
    <th>Designation</th>
    <th>Phone</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td>
        <img src="uploads/members/<?php echo $row['image']; ?>">
    </td>

    <td><?php echo $row['full_name']; ?></td>
    <td><?php echo $row['designation']; ?></td>
    <td><?php echo $row['phone']; ?></td>

    <td>
        <?php
        if($row['membership_status'] == "Active"){
            echo "<span style='color:green;font-weight:bold;'>Active</span>";
        } else {
            echo "<span style='color:red;font-weight:bold;'>Inactive</span>";
        }
        ?>
    </td>

    <td>
        <a class="btn view" href="member-profile.php?id=<?php echo $row['id']; ?>">View</a>
        <a class="btn edit" href="edit-member.php?id=<?php echo $row['id']; ?>">Edit</a>
        <a class="btn delete" href="delete-member.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this member?')">Delete</a>
    </td>
</tr>

<?php } ?>

</table>

<br>

<div class="pagination">

<?php

// COUNT TOTAL RECORDS
if(isset($_GET['search']) && $_GET['search'] != ""){

    $countQuery = mysqli_query($conn, "SELECT * FROM members 
        WHERE member_id LIKE '%$search%' 
        OR phone LIKE '%$search%' 
        OR full_name LIKE '%$search%'");

} else {

    $countQuery = mysqli_query($conn, "SELECT * FROM members");
}

$total = mysqli_num_rows($countQuery);
$pages = ceil($total / $limit);

for($i = 1; $i <= $pages; $i++){
    echo "<a href='members.php?page=$i&search=$search'>$i</a>";
}

?>

</div>

</div>

</body>
</html>