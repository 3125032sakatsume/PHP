<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<title>ＰＨＰ基礎</title>
</head>
<body>
<?php
$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];
$address=$_POST['address'];
$name= htmlspecialchars($name);
$email= htmlspecialchars($email);
$password= htmlspecialchars($password);
$address= htmlspecialchars($address);
print '下記の内容で登録しました。<br>';
print '<br>';
print '氏名：';
print $name;
print '<br>';
print 'パスワード：';
print $password;
print '<br>';
print 'メールアドレス：';
print $email;
print '<br>';
print '住所：';
print $address;
?>
</body>
</html>