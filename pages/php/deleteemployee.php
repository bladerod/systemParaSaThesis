<?php 
include "db.php";

try {
    if(isset($_GET['employee_id'])){
    $isActive=0;
    $isDeleted=1;
    $id = $_GET['employee_id'];
    $query = "UPDATE employee SET isActive=?, isDeleted=? WHERE employee_id = ?";
    $result = $conn->prepare($query);
    $data = array($isActive, $isDeleted, $id);
    $result->execute($data);
    header("location:../user.php?delete_success=1");
} 
} catch (PDOException $th) {
    echo "Error : " . $th->getMessage();
    
}
?>