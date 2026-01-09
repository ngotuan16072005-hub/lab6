<?php
if($_SERVER['REQUEST_METHOD']!=='POST'){
 echo "Không truy cập trực tiếp! <a href='register_member.php'>Quay lại</a>"; exit;
}

$name=trim($_POST['name']??'');
$email=trim($_POST['email']??'');
$phone=trim($_POST['phone']??'');
$dob=$_POST['dob']??'';
$gender=$_POST['gender']??'';
$address=trim($_POST['address']??'');

$err=[];
if($name==='')$err[]="Thiếu họ tên";
if(!filter_var($email,FILTER_VALIDATE_EMAIL))$err[]="Email sai";
if(!preg_match('/^[0-9]{9,11}$/',$phone))$err[]="SĐT 9–11 số";
if($dob==='')$err[]="Thiếu ngày sinh";

if($err){
 echo "<ul>";
 foreach($err as $e) echo "<li>$e</li>";
 echo "</ul><a href='register_member.php?".http_build_query($_POST)."'>Quay lại</a>";
 exit;
}

file_put_contents("../data/members.csv",
"$name,$email,$phone,$dob,$gender,$address\n", FILE_APPEND);

function e($v){return htmlspecialchars($v,ENT_QUOTES,'UTF-8');}
echo "<h3>Đăng ký thành công</h3>";
echo e($name)."<br>".e($email)."<br>".e($phone);
