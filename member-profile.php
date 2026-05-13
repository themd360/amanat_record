<?php
include "includes/auth.php";
include "includes/db.php";

// CHECK ID
if(!isset($_GET['id'])){
    header("Location: members.php");
    exit();
}

$id = intval($_GET['id']);

// GET MEMBER DATA
$memberQuery = mysqli_query($conn, "SELECT * FROM members WHERE id='$id'");
$member = mysqli_fetch_assoc($memberQuery);

if(!$member){
    echo "Member not found";
    exit();
}

// GET GUARANTOR
$gQuery = mysqli_query($conn, "SELECT * FROM guarantors WHERE member_id='$id'");
$guarantor = mysqli_fetch_assoc($gQuery);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Member Profile</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial, sans-serif;
            background:#DDEFE5;
        }

        .container{
            margin-left:240px;
            padding:30px;
        }

        .profile-card{
            background:white;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 10px 25px rgba(0,0,0,0.1);
        }

        /* HEADER */
        .header{
            background:linear-gradient(135deg,#0f172a,#1e3c72);
            color:white;
            padding:25px;
            text-align:center;
            position:relative;
        }

        .header img.logo{
            width:90px;
            height:90px;
            object-fit:cover;
            border-radius:50%;
            background:white;
            padding:5px;
            margin-bottom:10px;
        }

        .header h1{
            font-size:28px;
            margin-bottom:10px;
        }

        .header p{
            font-size:14px;
            margin:3px 0;
        }

        /* BODY */
        .content{
            padding:30px;
        }

        .top-section{
            display:flex;
            justify-content:space-between;
            gap:20px;
            flex-wrap:wrap;
        }

        .member-image{
            width:180px;
            height:180px;
            border-radius:15px;
            object-fit:cover;
            border:5px solid #1e3c72;
        }

        .details{
            flex:1;
        }

        .details h2{
            color:#2f5d50;
            margin-bottom:15px;
        }

        .info-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:15px;
        }

        .info-box{
            background:#f9fafc;
            padding:12px;
            border-radius:8px;
            border-left:4px solid #DDEFE5;
        }

        .info-box b{
            color:#2f5d50;
        }

        .section{
            margin-top:30px;
        }

        .section-title{
            background:#2f5d50;
            color:white;
            padding:10px 15px;
            border-radius:6px;
            margin-bottom:15px;
        }

        .status{
            padding:5px 12px;
            border-radius:20px;
            color:white;
            font-size:13px;
            font-weight:bold;
            display:inline-block;
        }

        .active{
            background:green;
        }

        .inactive{
            background:red;
        }

        .issued{
            background:#0ea5e9;
        }

        .expired{
            background:red;
        }

        .not-issued{
            background:orange;
        }

        /* QR */
        .qr-section{
            margin-top:30px;
            text-align:center;
        }

        .qr-section img{
            width:120px;
            height:120px;
            border:1px solid #ccc;
            padding:10px;
            background:white;
        }

        /* BUTTONS */
        .btn-area{
            margin-top:30px;
            text-align:center;
        }

        .btn{
            padding:12px 20px;
            border:none;
            border-radius:8px;
            cursor:pointer;
            color:white;
            font-size:15px;
            margin:5px;
            text-decoration:none;
            display:inline-block;
        }

        .print-btn{
            background:green;
        }

        .qr-btn{
            background:#2f5d50;
        }

        .btn:hover{
            opacity:0.9;
        }

        /* PRINT */
    @media print {
 
    body{
        background:white;
    }

    /* HIDE SIDEBAR */
    .sidebar{
        display:none !important;
    }

    /* REMOVE LEFT SPACE */
    .container{
        margin:0 !important;
        padding:0 !important;
        width:100%;
    }

    /* HIDE BUTTONS */
    .btn-area{
        display:none;
    }

    /* CLEAN PRINT */
    .profile-card{
        box-shadow:none;
        border:none;
    }

    /* FULL PAGE */
    .content{
        padding:20px;
    }

    /* REMOVE BACKGROUND COLORS FOR BETTER PRINT */
    .section-title{
        background:#1e3c72 !important;
        color:white !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .header{
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

}

    </style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="container">

<div class="profile-card">

    <!-- HEADER -->
    <div class="header">

        <!-- ORGANIZATION LOGO -->
        <img src="assets/images/logo.png" class="logo">

        <h1>AL-AMANAT ASSOCIATION OF NIGERIA</h1>

        <p>No. 59 Murtala Muhammad Way, Kano – Nigeria</p>

        <p>
            TEL: 08033860620, 08064770003, 08067564450
        </p>

    </div>
    

    <!-- CONTENT -->
    <div class="content">

                <div style="
                text-align:center;
                margin-bottom:20px;
                font-size:30px;
                font-weight:bold;
                color:#2f5d50;
                ">
                MEMBER BIO-DATA
                </div>

        <div class="top-section">


            <!-- MEMBER IMAGE -->
            <div>
                <img src="uploads/members/<?php echo $member['image']; ?>" 
                     class="member-image"
                     onerror="this.src='https://via.placeholder.com/180';">
            </div>

            <!-- DETAILS -->
            <div class="details">

                <h2><?php echo $member['full_name']; ?></h2>

                <div class="info-grid">

                    <div class="info-box">
                        <b>ID Number:</b><br>
                        <?php echo $member['member_id']; ?>
                    </div>

                    <div class="info-box">
                        <b>Phone Number:</b><br>
                        <?php echo $member['phone']; ?>
                    </div>
                    
                    <div class="info-box">
                        <b>Designation:</b><br>
                        <?php echo $member['designation']; ?>
                    </div>

                    <div class="info-box">
                    <b>Polling Unit:</b><br>
                    <?php echo $member['polling_unit']; ?>
                    </div>

                    <div class="info-box">
                    <b>NIN Number:</b><br>
                    <?php echo $member['nin_no']; ?>
                    </div>

                    <div class="info-box">
                        <b>Emergency Contact:</b><br>
                        <?php echo $member['emergency_contact']; ?>
                    </div>

                </div>

            </div>

        </div>

        <!-- ADDRESSES -->
        <div class="section">

            <div class="section-title">
                Address Information
            </div>

            <div class="info-grid">

                <div class="info-box">
                    <b>Shop Address:</b><br>
                    <?php echo $member['shop_address']; ?>
                </div>

                <div class="info-box">
                    <b>Home Address:</b><br>
                    <?php echo $member['home_address']; ?>
                </div>

            </div>

        </div>

        <!-- STATUS -->
        <div class="section">

            <div class="section-title">
                Membership Information
            </div>

            <div class="info-grid">

                <div class="info-box">

                    <b>Membership Status:</b><br><br>

                    <?php
                    if($member['membership_status']=="Active"){
                        echo "<span class='status active'>ACTIVE</span>";
                    } else {
                        echo "<span class='status inactive'>INACTIVE</span>";
                    }
                    ?>

                </div>

                <div class="info-box">

                    <b>ID Card Status:</b><br><br>

                    <?php

                    if($member['id_card_status']=="Issued"){
                        echo "<span class='status issued'>ISSUED</span>";
                    }

                    elseif($member['id_card_status']=="Expired"){
                        echo "<span class='status expired'>EXPIRED</span>";
                    }

                    else{
                        echo "<span class='status not-issued'>NOT ISSUED</span>";
                    }

                    ?>

                </div>

            </div>

        </div>

        <!-- GUARANTOR -->
        <div class="section">

            <div class="section-title">
                Guarantor Details
            </div>

            <div class="info-grid">

                <div class="info-box">
                    <b>Name:</b><br>
                    <?php echo $guarantor['guarantor_name']; ?>
                </div>

                <div class="info-box">
                    <b>Phone:</b><br>
                    <?php echo $guarantor['guarantor_phone']; ?>
                </div>

                <div class="info-box">
                    <b>Address:</b><br>
                    <?php echo $guarantor['guarantor_address']; ?>
                </div>

                <div class="info-box">
                    <b>Relationship:</b><br>
                    <?php echo $guarantor['relationship']; ?>
                </div>

            </div>

        </div>

        <!-- QR SECTION -->
        <div class="qr-section">

            <h3>QR Code</h3>
            <br>

            <?php if(!empty($member['qr_code'])){ ?>

                <img src="<?php echo $member['qr_code']; ?>">

            <?php } else { ?>

                <!-- PLACEHOLDER -->
                <img src="assets/images/qr-placeholder.png">

            <?php } ?>

        </div>

        <!-- BUTTONS -->
        <div class="btn-area">

            <button class="btn print-btn" onclick="window.print()">
                Print Bio Data
            </button>

            <a href="generate-qr.php?id=<?php echo $member['id']; ?>" class="btn qr-btn">
                Generate QR Code
            </a>

        </div>

    </div>

</div>

</div>

</body>
</html>