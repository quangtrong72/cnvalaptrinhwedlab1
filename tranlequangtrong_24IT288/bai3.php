<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Xuất số thành chữ</title>
</head>

<body>
<?php
$chu = "";

if (isset($_POST["so"])) {
    $so = $_POST["so"];
    if (is_numeric($so)) {
        switch ((int)$so) {
            case 0: $chu = "Không"; break;
            case 1: $chu = "Một"; break;
            case 2: $chu = "Hai"; break;
            case 3: $chu = "Ba"; break;
            case 4: $chu = "Bốn"; break;
            case 5: $chu = "Năm"; break;
            case 6: $chu = "Sáu"; break;
            case 7: $chu = "Bảy"; break;
            case 8: $chu = "Tám"; break;
            case 9: $chu = "Chín"; break;
            default: $chu = "Không hợp lệ (chỉ nhập 0-9)"; break;
        }
    } else {
        $chu = "Vui lòng nhập số!";
    }
}
?>
<form action="xuat_so_thanh_chu.php" method="POST">
<table width="519" border="1" cellspacing="0" cellpadding="5">
<tr>
    <td colspan="3" bgcolor="#336699" style="color:white;"><strong>Đọc số</strong></td>
</tr>
<tr>
    <td>Nhập số (0-9)</td>
    <td width="69" rowspan="2">
        <input type="submit" name="button" id="button" value="Submit" />
    </td>
    <td>Bằng chữ</td>
</tr>
<tr>
    <td width="177">
        <input type="text" name="so" id="textfield" 
               value="<?php if(isset($so)) echo htmlspecialchars($so); ?>" />
    </td>
    <td width="232">
        <input type="text" name="chu" id="textfield2" readonly 
               value="<?php echo $chu; ?>" />
    </td>
</tr>
</table>
</form>
</body>
</html>
