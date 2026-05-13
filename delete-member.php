<?php
include "includes/auth.php";
include "includes/db.php";

// CHECK IF ID EXISTS
if(!isset($_GET['id'])){
    header("Location: members.php");
    exit();
}

$id = intval($_GET['id']);

// STEP 1: DELETE GUARANTOR FIRST (SAFE RELATIONSHIP DELETE)
$deleteGuarantor = mysqli_query($conn, "DELETE FROM guarantors WHERE member_id='$id'");

// STEP 2: DELETE MEMBER
$deleteMember = mysqli_query($conn, "DELETE FROM members WHERE id='$id'");

if($deleteMember){
    echo "<script>
        alert('Member deleted successfully');
        window.location='members.php';
    </script>";
} else {
    echo "<script>
        alert('Error deleting member');
        window.location='members.php';
    </script>";
}
?>