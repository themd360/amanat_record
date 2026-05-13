<?php
include "includes/auth.php";
include "includes/db.php";

// CHECK ID
if(!isset($_GET['id'])){
    header("Location: members.php");
    exit();
}

$id = intval($_GET['id']);

// FETCH MEMBER
$result = mysqli_query($conn, "SELECT * FROM members WHERE id='$id'");
$member = mysqli_fetch_assoc($result);

if(!$member){
    echo "Member not found";
    exit();
}

// UPDATE DATA
if(isset($_POST['update'])){

    $member_id = $_POST['member_id'];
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

    // IMAGE HANDLING
    if(!empty($_FILES['image']['name'])){

        $image = time().'_'.$_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp, "uploads/members/".$image);

        $updateQuery = "UPDATE members SET 
            member_id='$member_id',
            image='$image',
            full_name='$full_name',
            designation='$designation',
            phone='$phone',
            emergency_contact='$emergency_contact',
            polling_unit='$polling_unit',
            nin_no='$nin_no',
            shop_address='$shop_address',
            home_address='$home_address',
            membership_status='$membership_status',
            id_card_status='$id_card_status'
            WHERE id='$id'";

    } else {

        $updateQuery = "UPDATE members SET 
            member_id='$member_id',
            full_name='$full_name',
            designation='$designation',
            phone='$phone',
            emergency_contact='$emergency_contact',
            polling_unit='$polling_unit',
            nin_no='$nin_no',
            shop_address='$shop_address',
            home_address='$home_address',
            membership_status='$membership_status',
            id_card_status='$id_card_status'
            WHERE id='$id'";
    }

    $run = mysqli_query($conn, $updateQuery);

    if($run){
        echo "<script>
            alert('Member Updated Successfully');
            window.location='members.php';
        </script>";
    } else {
        echo "<script>
            alert('Update Failed');
        </script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Member</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial;
            background:#DDEFE5;
        }

        .container{
            margin-left:240px;
            padding:30px;
        }

        .form-box{
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 10px 20px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
            margin-bottom:20px;
            color:#2f5d50;
        }

        .grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:15px;
        }

        label{
            font-weight:bold;
            color:#2f5d50;
        }

        input, select, textarea{
            width:100%;
            padding:10px;
            margin-top:5px;
            border:1px solid #ccc;
            border-radius:8px;
        }

        textarea{
            height:80px;
            resize:none;
        }

        .full{
            grid-column:1/3;
        }

        .btn{
            margin-top:20px;
            background:#2f5d50;
            color:white;
            padding:12px;
            border:none;
            width:100%;
            border-radius:8px;
            cursor:pointer;
        }

        .btn:hover{
            background:#244d42;
        }

        @media(max-width:768px){
            .container{
                margin-left:0;
            }

            .grid{
                grid-template-columns:1fr;
            }

            .full{
                grid-column:auto;
            }
        }

    </style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="container">

<div class="form-box">

    <h2>EDIT MEMBER</h2>

    <form method="POST" enctype="multipart/form-data">

        <div class="grid">

            <div>
                <label>Member ID</label>
                <input type="text" name="member_id" value="<?php echo $member['member_id']; ?>" required>
            </div>

            <div>
                <label>Full Name</label>
                <input type="text" name="full_name" value="<?php echo $member['full_name']; ?>" required>
            </div>

            <div>
                <label>Designation</label>
                <input type="text" name="designation" value="<?php echo $member['designation']; ?>">
            </div>

            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="<?php echo $member['phone']; ?>" required>
            </div>

            <div>
                <label>Emergency Contact</label>
                <input type="text" name="emergency_contact" value="<?php echo $member['emergency_contact']; ?>">
            </div>

            <div>
                <label>Polling Unit</label>
                <input type="text" name="polling_unit" value="<?php echo $member['polling_unit']; ?>">
            </div>

            <div>
                <label>NIN Number</label>
                <input type="text" name="nin_no" value="<?php echo $member['nin_no']; ?>">
            </div>

            <div>
                <label>Membership Status</label>
                <select name="membership_status">

                    <option <?php if($member['membership_status']=="Active") echo "selected"; ?>>
                        Active
                    </option>

                    <option <?php if($member['membership_status']=="Inactive") echo "selected"; ?>>
                        Inactive
                    </option>

                </select>
            </div>

            <div>
                <label>ID Card Status</label>
                <select name="id_card_status">

                    <option <?php if($member['id_card_status']=="Issued") echo "selected"; ?>>
                        Issued
                    </option>

                    <option <?php if($member['id_card_status']=="Not Issued") echo "selected"; ?>>
                        Not Issued
                    </option>

                    <option <?php if($member['id_card_status']=="Expired") echo "selected"; ?>>
                        Expired
                    </option>

                </select>
            </div>

            <div class="full">
                <label>Shop Address</label>
                <textarea name="shop_address"><?php echo $member['shop_address']; ?></textarea>
            </div>

            <div class="full">
                <label>Home Address</label>
                <textarea name="home_address"><?php echo $member['home_address']; ?></textarea>
            </div>

            <div class="full">
                <label>Change Image (Optional)</label>
                <input type="file" name="image">
            </div>

        </div>

        <button class="btn" name="update">
            UPDATE MEMBER
        </button>

    </form>

</div>

</div>

</body>
</html>