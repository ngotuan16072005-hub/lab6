<?php
$books=json_decode(file_get_contents("../data/books.json"),true)??[];
function e($v){return htmlspecialchars($v,ENT_QUOTES,'UTF-8');}
?>
<table border="1">
<tr><th>Mã</th><th>Tên</th><th>Tác giả</th><th>Năm</th><th>TL</th><th>SL</th></tr>
<?php foreach($books as $b): ?>
<tr>
<td><?=e($b['id'])?></td>
<td><?=e($b['name'])?></td>
<td><?=e($b['author'])?></td>
<td><?=e($b['year'])?></td>
<td><?=e($b['cat'])?></td>
<td><?=e($b['qty'])?></td>
</tr>
<?php endforeach;?>
</table>
