<?php
$name=$_POST['name'];
$email=$_POST['email'];
$address=$_POST['address'];
$password=$_POST['password'];
$name= htmlspecialchars($name);
$email= htmlspecialchars($email);
$address= htmlspecialchars($address);
$password= htmlspecialchars($password);
if($name=='')
  {
print '会員名が入力されていません。<br>';
}
else
{
print 'ようこそ';
print $name;
print '様';
print '<br>';
}
if($password=='')
  {
print 'パスワードが入力されていません。<br>';
}
else
{
print 'パスワード：';
print $password;
print '<br>';
}
if($email=='')
{
print 'メールアドレスが入力されていません。<br>';
}
else {
print 'メールアドレス：';
print $email;
print '<br>';
}
if($address=='')
{
print '住所が入力されていません。<br>';
}
else
{
print '住所：';
print $address;
print '<br>';
}
if($name==''||$email==''||$address==''||$password=='')
{
print'<form>';
print'<input type="button" onclick="history.back()" value="戻る">';
print'</form>';
}
else
{
print'<form method="post" action="member_add_done.php">';
print'<input name="name" type="hidden" value="'.$name.'">';
print'<input name="email" type="hidden" value="'.$email.'">';
print'<input name="address" type="hidden" value="'.$address.'">';
print'<input name="password" type="hidden" value="'.$password.'">';
print'<input type="button" onclick="history.back()" value="戻る">';
print'<input type="submit" value="OK">';
}
print'</form>';
?>