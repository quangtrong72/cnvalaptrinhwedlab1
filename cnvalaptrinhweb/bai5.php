<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Giải phương trình bậc 2</title>
</head>

<body>
<?php
// Giải phương trình bậc 1
function giai_pt_bac_1($a, $b)
{
    if ($a == 0) {
        if ($b == 0)
            $nghiem = "Phương trình có vô số nghiệm";
        else
            $nghiem = "Phương trình vô nghiệm";
    } else {
        $x = round(-$b / $a, 2);
        $nghiem = "x = $x";
    }
    return $nghiem;
}

// Giải phương trình bậc 2
function giai_pt_bac_2($a, $b, $c)
{
    if ($a == 0) {
        return giai_pt_bac_1($b, $c);
    } else {
        $delta = pow($b, 2) - 4 * $a * $c;
        if ($delta < 0) {
            return "Phương trình vô nghiệm";
        } else if ($delta == 0) {
            $x = round(-$b / (2 * $a), 2);
            return "Phương trình có nghiệm kép x1 = x2 = $x";
        } else {
            $can = sqrt($delta);
            $x1 = round((-$b + $can) / (2 * $a), 2);
            $x2 = round((-$b - $can) / (2 * $a), 2);
            return "Phương trình có 2 nghiệm phân biệt: x1 = $x1, x2 = $x2";
        }
    }
}

$nghiem = "";
if (isset($_POST["a"], $_POST["b"], $_POST["c"])) {
    $a = $_POST["a"];
    $b = $_POST["b"];
    $c = $_POST["c"];
    if (is_numeric($a) && is_numeric($b) && is_numeric($c)) {
        $nghiem = giai_pt_bac_2($a, $b, $c);
    } else {
        $nghiem = "Vui lòng nhập số hợp lệ!";
    }
}
?>
<form action="giai_pt_bac_2.php" method="post">
<table width="806" border="1" cellspacing="0" cellpadding="5">
<tr>
    <td colspan="4" bgcolor="#336699" style="color:white;"><strong>Giải phương trình bậc 2</strong></td>
</tr>
<tr>
    <td width="83">Phương trình</td>
    <td width="236">
        <input name="a" type="text" value="<?php if(isset($a)) echo htmlspecialchars($a); ?>" /> X² +
    </td>
    <td width="218">
        <input type="text" name="b" value="<?php if(isset($b)) echo htmlspecialchars($b); ?>" /> X +
    </td>
    <td width="241">
        <input type="text" name="c" value="<?php if(isset($c)) echo htmlspecialchars($c); ?>" /> = 0
    </td>
</tr>
<tr>
    <td colspan="4">
        Nghiệm:
        <input type="text" readonly value="<?php echo $nghiem; ?>" style="width:90%;" />
    </td>
</tr>
<tr>
    <td colspan="4" align="center">
        <input type="submit" name="chao" value="Xuất" />
    </td>
</tr>
</table>
</form>
</body>
</html>
