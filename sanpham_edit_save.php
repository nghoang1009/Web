<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <?php
        $id_SP = $_REQUEST["idsp"];
        $name_sp = $_REQUEST["txt_tensp"];
        $gia_sp = $_REQUEST["num_gia"];
        $soluong = $_REQUEST["num_sl"];
        $hangsp = $_REQUEST["txt_hang"];
        $baohanh = $_REQUEST["txt_baohanh"];
        $note = $_REQUEST["txt_ghichu"];

        $conn=mysqli_connect("localhost","root","", "quanlyshopdt") or die ("Không connect đc với máy chủ");

        $sql_edit= "UPDATE `sanpham` SET `tenSP` = '$name_sp', `gia` = '$gia_sp', `sl` = '$soluong', `hang` = '$hangsp', `ghiChu` = '$note', `baoHanh` = '$baohanh' WHERE `sanpham`.`id_SP` = $id_SP;";

        mysqli_query($conn,$sql_edit) or die("Query unsucessful");
        header("Location: sanpham.php");
    ?>
</body>
</html>