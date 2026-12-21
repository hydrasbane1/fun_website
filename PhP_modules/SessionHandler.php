<?php
session_start();
require($_SERVER['DOCUMENT_ROOT'].'/PhP_modules/LoginModel.php');
$LM = new LoginModel();

$User;

if(!array_key_exists('userID',$_SESSION)){
	$_SESSION['userID'] = -1;
}
if($_SESSION['userID'] > 0){
	$Userlist = $LM->getUserByID($_SESSION['userID']);
	$User = $Userlist[0];
}
echo($_SESSION['userID']);
?>
