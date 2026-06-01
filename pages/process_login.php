<?php 
session_start();
require_once "php/db.php";
require_once "php/function.php";

$uname=cleanText($_POST['txtUname']);
$pword=sha1($_POST['txtPword']);
try {
    $sql="SELECT * FROM vwemployee WHERE user_name=? and pass_word=? and status='Active'";
    $data=array($uname,$pword);
    $stmt=$conn->prepare($sql);
    $stmt->execute($data);
    $row=$stmt->fetch();
    #solution 1
    $counter=$stmt->rowCount();
    if($counter){
        $_SESSION['employee_id']=$row[0];
        $_SESSION['name']=$row[2];
        $_SESSION['role']=$row[6];
        $_SESSION['image_path']=$row[1];
        if($row[6] === 'Cashier'){
            header("location:transaction");
        }else{
            header("location:dashboard");
        }
    }else{
        header("location:login?try=1");
    }

    #solUtion 2 
    // if($row){
    //     header("location:users.php");
    // }else{
    //     header("location:login.php?try=1");
    // }
} catch (PDOException $th) {
    echo $th->geTMessage();
}



?>
