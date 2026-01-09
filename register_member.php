<?php
$old = $_GET ?? [];
function old($k){ return htmlspecialchars($GLOBALS['old'][$k] ?? '',ENT_QUOTES,'UTF-8');}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Đăng ký thẻ</title></head>
<body>
<h2>Đăng ký thẻ thư viện</h2>
<form method="post" action="member_result.php">
Họ tên*: <input name="name" value="<?=old('name')?>"><br>
Email*: <input name="email" value="<?=old('email')?>"><br>
SĐT*: <input name="phone" value="<?=old('phone')?>"><br>
Ngày sinh*: <input type="date" name="dob" value="<?=old('dob')?>"><br>
Giới tính:
<input type="radio" name="gender" value="Nam">Nam
<input type="radio" name="gender" value="Nữ">Nữ
<input type="radio" name="gender" value="Khác">Khác<br>
Địa chỉ:<br>
<textarea name="address"><?=old('address')?></textarea><br>
<button type="submit">Submit</button>
<button type="reset">Reset</button>
</form>
</body>
</html>
