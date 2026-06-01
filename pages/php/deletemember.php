<?php 
include "db.php";

try {
    if(isset($_GET['members_id'])){
        // Get all members and find the one with matching MD5 hash
        $query = "SELECT members_id FROM membership";
        $stmt = $conn->query($query);
        $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $foundId = null;
        foreach ($members as $member) {
            if (md5($member['members_id']) === $_GET['members_id']) {
                $foundId = $member['members_id'];
                break;
            }
        }
        
        if ($foundId) {
            $isActive = 0;
            $isDeleted = 1;
            $query = "UPDATE membership SET isActive=?, isDeleted=? WHERE members_id = ?";
            $result = $conn->prepare($query);
            $data = array($isActive, $isDeleted, $foundId);
            $result->execute($data);
            header("location:../members.php?delete_success=1");
        } else {
            header("location:../members.php?error=invalid_id");
        }
    } 
} catch (PDOException $th) {
    echo "Error : " . $th->getMessage();
}
?>