<?php
$books=json_decode(file_get_contents("../data/books.json"),true)??[];
$err=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
$id=trim($_POST['id']??'');
$name=trim($_POST['name']??'');
$author=trim($_POST['author']??'');
$year=(int)($_POST['year']??0);
$qty=(int)($_POST['qty']??-1);
$cat=$_POST['category']??'';

foreach($books as $b) if($b['id']===$id)$err[]="Trùng mã";

if($year<1900||$year>date('Y'))$err[]="Năm sai";
if($qty<0)$err[]="SL >=0";

if(!$err){
$books[]=compact('id','name','author','year','cat','qty');
file_put_contents("../data/books.json",json_encode($books,JSON_PRETTY_PRINT));
header("Location:list_books.php"); exit;
}}
?>
<form method="post">
Mã:<input name="id"><br>
Tên:<input name="name"><br>
Tác giả:<input name="author"><br>
Năm:<input type="number" name="year"><br>
Thể loại:
<select name="category">
<option>Giáo trình</option><option>Kỹ năng</option>
<option>Văn học</option><option>Khoa học</option><option>Khác</option>
</select><br>
SL:<input type="number" name="qty"><br>
<button>Thêm</button>
</form>
