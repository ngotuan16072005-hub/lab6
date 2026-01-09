<?php
$sum=0;
for($i=0;$i<3;$i++){
 $q=(int)($_POST['qty'][$i]??0);
 $p=(int)($_POST['price'][$i]??0);
 if($q>0&&$p>0)$sum+=$q*$p;
}
$d=$sum*($_POST['discount']/100);
$v=($sum-$d)*($_POST['vat']/100);
$total=$sum-$d+$v;
echo "Tổng: ".number_format($total,0,',','.')." đ";

file_put_contents("../data/invoices/invoice_".time().".json",
json_encode($_POST,JSON_PRETTY_PRINT));
