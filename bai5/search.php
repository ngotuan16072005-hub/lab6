<?php
$kw=trim($_GET['kw']??'');
$cat=$_GET['category']??'all';
$books=json_decode(file_get_contents("../data/books.json"),true)??[];
?>
<form>
<input name="kw" value="<?=htmlspecialchars($kw)?>">
<select name="category">
<option value="all">All</option>
<option>Giáo trình</option><option>Kỹ năng</option>
<option>Văn học</option><option>Khoa học</option>
</select>
<button>Search</button>
</form>
<table border="1">
<?php foreach($books as $b):
 if($kw && stripos($b['name'],$kw)===false)continue;
 if($cat!='all' && $b['cat']!=$cat)continue;
?>
<tr><td><?=htmlspecialchars($b['name'])?></td></tr>
<?php endforeach;?>
</table>
