<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xóa sản phẩm</title>
</head>
<body>
    <?php
	$idsp = $_REQUEST["idsp"];
	$conn=mysqli_connect("localhost","root","") or die ("Không connect đc với máy chủ");
    //Chọn CSDL để làm việc
    mysqli_select_db($conn,"quanlyshopdt") or die ("Không tìm thấy CSDL");
    //Tạo câu truy vấn
    $sql_del_hangxs="DELETE FROM sanpham WHERE `sanpham`.`id_SP` = $idsp";
	mysqli_query($conn,$sql_del_hangxs);
	header("Location: sanpham.php");
	?>
</body>
</html>