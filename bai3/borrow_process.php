<?php
if($_SERVER['REQUEST_METHOD']!=='POST'){echo "Truy cập sai";exit;}

$members=file("../data/members.csv",FILE_IGNORE_NEW_LINES);
$books=json_decode(file_get_contents("../data/books.json"),true)??[];
$borrows=json_decode(file_get_contents("../data/borrows.json"),true)??[];

$m=$_POST['member']??'';
$b=$_POST['book']??'';
$d=$_POST['date']??'';
$days=(int)($_POST['days']??0);

$okMember=false;
foreach($members as $line){
 if(strpos($line,$m)===0)$okMember=true;
}
if(!$okMember)die("TV không tồn tại");

foreach($books as &$bk){
 if($bk['id']===$b && $bk['qty']>0){
  $bk['qty']--;
  $borrows[]=[
   'id'=>time(),
   'member'=>$m,
   'book'=>$b,
   'borrow'=>$d,
   'return'=>date('Y-m-d',strtotime("$d +$days days")),
   'status'=>'Đang mượn'
  ];
  file_put_contents("../data/books.json",json_encode($books,JSON_PRETTY_PRINT));
  file_put_contents("../data/borrows.json",json_encode($borrows,JSON_PRETTY_PRINT));
  echo "Mượn thành công"; exit;
 }
}
echo "Sách không hợp lệ";
