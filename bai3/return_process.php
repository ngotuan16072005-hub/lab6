<?php
$borrows=json_decode(file_get_contents("../data/borrows.json"),true)??[];
$books=json_decode(file_get_contents("../data/books.json"),true)??[];

$id=$_POST['id']??'';
foreach($borrows as &$br){
 if($br['id']==$id && $br['status']=='Đang mượn'){
  $br['status']='Đã trả';
  foreach($books as &$b)
   if($b['id']===$br['book'])$b['qty']++;
  file_put_contents("../data/books.json",json_encode($books,JSON_PRETTY_PRINT));
  file_put_contents("../data/borrows.json",json_encode($borrows,JSON_PRETTY_PRINT));
  echo "Trả thành công"; exit;
 }
}
echo "Phiếu không hợp lệ";
