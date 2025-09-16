<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Chào các bạn</title>
</head>

<body>
<?php 
$xuat_ten = "";

if (isset($_POST["ten"]) && !empty($_POST["ten"])) {
    $ten = htmlspecialchars($_POST["ten"]); 
    $xuat_ten = "Chào bạn " . $ten;
}
?>
<form action="vidu.php" method="post">
<table width="300" border="1" cellspacing="0" cellpadding="5">
<tr>
    <td colspan="2" bgcolor="#336699" style="color:white;"><strong>In lời chào</strong></td>
</tr>
<tr>
    <td width="100">Họ tên bạn</td>
    <td><input type="text" name="ten" id="chao3" /></td>
</tr>
<tr>
    <td colspan="2">
        <label><?php echo $xuat_ten; ?></label>
    </td>
</tr>
<tr>
    <td colspan="2" align="center">
        <input type="submit" name="chao" id="chao" value="Xuất" />
    </td>
</tr>
</table>
</form>
</body>
</html>
