<?php
include "includes/auth.php";
include "includes/db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Member</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial, sans-serif;
            background:#f4f6f9;
        }

        .container{
            margin-left:240px;
            padding:30px;
        }

        .form-card{
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 10px 25px rgba(0,0,0,0.1);
        }

        .form-title{
            text-align:center;
            margin-bottom:25px;
            color:#2f5d50;
        }

        .form-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px;
        }

        .full-width{
            grid-column:1 / 3;
        }

        label{
            font-weight:bold;
            margin-bottom:5px;
            display:block;
            color:#2f5d50;
        }

        input,
        select,
        textarea{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:8px;
            outline:none;
            transition:0.3s;
        }

        input:focus,
        select:focus,
        textarea:focus{
            border-color:#2f5d50;
        }

        textarea{
            resize:none;
            height:100px;
        }

        .section-title{
            margin-top:30px;
            margin-bottom:15px;
            background:#2f5d50;
            color:white;
            padding:10px;
            border-radius:6px;
        }

        .submit-btn{
            margin-top:25px;
            background:#2f5d50;
            color:white;
            padding:14px 20px;
            border:none;
            border-radius:8px;
            cursor:pointer;
            font-size:16px;
        }

        .submit-btn:hover{
            background:#16325c;
        }

        @media(max-width:768px){

            .container{
                margin-left:0;
            }

            .form-grid{
                grid-template-columns:1fr;
            }

            .full-width{
                grid-column:auto;
            }
        }

    </style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="container">

<div class="form-card">

    <h2 class="form-title">
        MEMBER REGISTRATION FORM
    </h2>

    <form method="POST" enctype="multipart/form-data">

        <!-- MEMBER INFORMATION -->
        <div class="section-title">
            Member Information
        </div>

        <div class="form-grid">

            <div>
                <label>Member ID</label>
                <input type="text" name="member_id" required>
            </div>

            <div>
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>

            <div>
                <label>Designation</label>
                <input type="text" name="designation">
            </div>

            <div>
                <label>Phone Number</label>
                <input type="text" name="phone" required>
            </div>

            <div>
                <label>Emergency Contact</label>
                <input type="text" name="emergency_contact">
            </div>

            <div>
                <label>Polling Unit</label>
                <input type="text" name="polling_unit">
            </div>

            <div>
                <label>NIN Number</label>
                <input type="text" name="nin_no">
            </div>

            <div>
                <label>Membership Status</label>
                <select name="membership_status">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>

            <div>
                <label>ID Card Status</label>
                <select name="id_card_status">
                    <option value="Issued">Issued</option>
                    <option value="Not Issued">Not Issued</option>
                    <option value="Expired">Expired</option>
                </select>
            </div>

            <div class="full-width">
                <label>Shop Address</label>
                <textarea name="shop_address"></textarea>
            </div>

            <div class="full-width">
                <label>Home Address</label>
                <textarea name="home_address"></textarea>
            </div>

            <div class="full-width">
                <label>Member Image</label>
                <input type="file" name="image" required>
            </div>

        </div>

        <!-- GUARANTOR -->
        <div class="section-title">
            Guarantor Details
        </div>

        <div class="form-grid">

            <div>
                <label>Guarantor Name</label>
                <input type="text" name="g_name">
            </div>

            <div>
                <label>Guarantor Phone</label>
                <input type="text" name="g_phone">
            </div>

            <div>
                <label>Relationship</label>
                <input type="text" name="relationship">
            </div>

            <div class="full-width">
                <label>Guarantor Address</label>
                <textarea name="g_address"></textarea>
            </div>

        </div>

        <button type="submit" name="save" class="submit-btn">
            Register Member
        </button>

    </form>

</div>

</div>

</body>
</html>

<?php

if(isset($_POST['save'])){

    $member_id = $_POST['member_id'];

    // CHECK DUPLICATE ID
    $check = mysqli_query($conn, "SELECT * FROM members WHERE member_id='$member_id'");

    if(mysqli_num_rows($check) > 0){

        echo "<script>
            alert('Member ID already exists');
        </script>";

        exit();
    }

    $full_name = $_POST['full_name'];
    $designation = $_POST['designation'];
    $phone = $_POST['phone'];
    $emergency_contact = $_POST['emergency_contact'];
    $polling_unit = $_POST['polling_unit'];
    $nin_no = $_POST['nin_no'];
    $shop_address = $_POST['shop_address'];
    $home_address = $_POST['home_address'];
    $membership_status = $_POST['membership_status'];
    $id_card_status = $_POST['id_card_status'];

    $g_name = $_POST['g_name'];
    $g_phone = $_POST['g_phone'];
    $g_address = $_POST['g_address'];
    $relationship = $_POST['relationship'];

    // IMAGE
    $image = time().'_'.$_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "uploads/members/".$image);

    // INSERT MEMBER
    $query = "INSERT INTO members
    (
        member_id,
        image,
        full_name,
        designation,
        phone,
        emergency_contact,
        polling_unit,
        nin_no,
        shop_address,
        home_address,
        membership_status,
        id_card_status
    )

    VALUES
    (
        '$member_id',
        '$image',
        '$full_name',
        '$designation',
        '$phone',
        '$emergency_contact',
        '$polling_unit',
        '$nin_no',
        '$shop_address',
        '$home_address',
        '$membership_status',
        '$id_card_status'
    )";

    $result = mysqli_query($conn, $query);

    if($result){

        $last_id = mysqli_insert_id($conn);

        // INSERT GUARANTOR
        mysqli_query($conn, "INSERT INTO guarantors
        (
            member_id,
            guarantor_name,
            guarantor_phone,
            guarantor_address,
            relationship
        )

        VALUES
        (
            '$last_id',
            '$g_name',
            '$g_phone',
            '$g_address',
            '$relationship'
        )");

        echo "<script>
            alert('Member Registered Successfully');
            window.location='members.php';
        </script>";

    } else {

        echo "<script>
            alert('Error Registering Member');
        </script>";
    }

}
?>