<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chào các bạn</title>
</head>

<body>
<?php 
$nghiem = ""; 

if (isset($_POST["a"]) && isset($_POST["b"])) {
    $a = $_POST["a"];
    $b = $_POST["b"];

    if (is_numeric($a) && is_numeric($b)) {
        if ($a == 0) {
            if ($b == 0) {
                $nghiem = "Phương trình có vô số nghiệm";
            } else {
                $nghiem = "Phương trình vô nghiệm";
            }
        } else {
            $x = -($b / $a);
            $x = round($x, 2); 
            $nghiem = "x = $x";
        }
    } else {
        $nghiem = "Vui lòng nhập số hợp lệ!";
    }
}
?>
<form action="vidu.php" method="post">
<table width="744" border="1" cellspacing="0" cellpadding="5">
<tr>
    <td colspan="3" bgcolor="#336699" style="color:white;"><strong>Giải phương trình bậc 1</strong></td>
</tr>
<tr>
    <td width="120">Phương trình</td>
    <td width="250">
        <input name="a" type="text" value="<?php if(isset($a)) echo htmlspecialchars($a); ?>" /> X +
    </td>
    <td width="352">
        <input name="b" type="text" value="<?php if(isset($b)) echo htmlspecialchars($b); ?>" /> = 0
    </td>
</tr>
<tr>
    <td colspan="3">
        Nghiệm:
        <input name="kq" type="text" readonly value="<?php echo $nghiem; ?>" />
    </td>
</tr>
<tr>
    <td colspan="3" align="center" valign="middle">
        <input type="submit" name="chao" id="chao" value="Xuất" />
    </td>
</tr>
</table>
</form>
</body>
</html>
