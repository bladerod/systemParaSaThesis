<?php
require_once "db.php";
require_once "function.php";

if(isset($_POST['update_member'])) {
    // Get the hashed ID from the form
    $hashed_id = $_POST['members_id'] ?? '';
    
    // Store it in GET for the updateMember function to process
    $_GET['members_id'] = $hashed_id;
    
    // Call the update function
    updateMember();
    
    // Redirect back to members page
    header("Location: members.php");
    exit;
}
?> 