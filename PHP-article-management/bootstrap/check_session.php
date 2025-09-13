<?php

if(!isset($_SESSION['isLogin']) || $_SESSION['isLogin'] !== true) {
    header("Location: index.php?notLogin");
    exit;
}

$userType = $_SESSION['userType'];
$isAuthorized = false;
if(isset(ROLES[$userType])){
    foreach(ROLES[$userType] as $role){
        if($role === basename($_SERVER['REQUEST_URI'])){
            $isAuthorized = true;
            break;
        }
    }
    if($isAuthorized !== true){
        header('Location dashboard.php?access denied!'); die;
    }
}else{
        header('Location dashboard.php?access denied!'); die;
}

