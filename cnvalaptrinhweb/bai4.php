<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Tính toán dãy số</title>
</head>

<body>
<?php 
// Khởi tạo mặc định để tránh lỗi
$tong = $tich = $tong_chan = $tong_le = "";

if (isset($_POST["so_dau"]) && isset($_POST["so_cuoi"])) {
    $so_dau = $_POST["so_dau"];
    $so_cuoi = $_POST["so_cuoi"];

    if (is_numeric($so_dau) && is_numeric($so_cuoi)) {
        $so_dau = (int)$so_dau;
        $so_cuoi = (int)$so_cuoi;

        $tong = 0;
        $tich = 1;
        $tong_chan = 0;
        $tong_le = 0;

        for ($i = $so_dau; $i <= $so_cuoi; $i++) {
            $tong += $i;
            $tich *= $i;
            if ($i % 2 == 0) {
                $tong_chan += $i;
            } else {
                $tong_le += $i;
            }
        }
    } else {
        $tong = $tich = $tong_chan = $tong_le = "Vui lòng nhập số!";
    }
}
?>
<form action="tong_for.php" method="post">
<table width="728" border="1" cellspacing="0" cellpadding="5">
<tr>
    <td width="122">&nbsp;</td>
    <td width="76">Số bắt đầu</td>
    <td width="169">
        <input type="text" name="so_dau" 
               value="<?php if (isset($so_dau)) echo htmlspecialchars($so_dau); ?>" />
    </td>
    <td width="152">Số kết thúc</td>
    <td width="175">
        <input type="text" name="so_cuoi" 
               value="<?php if (isset($so_cuoi)) echo htmlspecialchars($so_cuoi); ?>" />
    </td>
</tr>
<tr>
    <td colspan="5"><strong>Kết quả</strong></td>
</tr>
<tr>
    <td>Tổng các số</td>
    <td colspan="4">
        <input type="text" readonly value="<?php echo $tong; ?>" />
    </td>
</tr>
<tr>
    <td>Tích các số</td>
    <td colspan="4">
        <input type="text" readonly value="<?php echo $tich; ?>" />
    </td>
</tr>
<tr>
    <td>Tổng các số chẵn</td>
    <td colspan="4">
        <input type="text" readonly value="<?php echo $tong_chan; ?>" />
    </td>
</tr>
<tr>
    <td>Tổng các số lẻ</td>
    <td colspan="4">
        <input type="text" readonly value="<?php echo $tong_le; ?>" />
    </td>
</tr>
<tr>
    <td colspan="5" align="center">
        <input type="submit" name="button" value="Tính toán" />
    </td>
</tr>
</table>
</form>
</body>
</html>
