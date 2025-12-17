<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa sản phẩm</title>
</head>
<body>
    <?php
        $idsp = $_REQUEST["idsp"];
        $conn=mysqli_connect("localhost","root","") or die ("Không connect đc với máy chủ");
        //Chọn CSDL để làm việc
        mysqli_select_db($conn,"quanlyshopdt") or die ("Không tìm thấy CSDL");
        $sql_select = "Select * from `sanpham` where `id_SP` = '$idsp'";
        $result = mysqli_query($conn, $sql_select);
        $row = mysqli_fetch_object($result);

        $id_sp = $row->id_SP;
        $name_sp = $row->tenSP;
        $gia_sp = $row->gia;
        $soluong = $row->sl;
        $hangsp = $row->hang;
        $baohanh = $row->baoHanh;
        $hinhanh = $row->hinhanh;
        $note = $row->ghiChu;
    ?>

    <form method="post" action="sanpham_edit_save.php?idsp= <?php echo $idsp ?>" enctype="multipart/form-data">
        <table align="center" border="1">
        <tr>
            <td colspan="2" align="center">Sửa sản phẩm</td>
        </tr>
        <tr>
            <td>Tên sản phẩm</td>
            <td>
                <input type="text" name="txt_tensp" value="<?php echo $name_sp ?>">
            </td>
        </tr>
        <tr>
            <td>Giá</td>
            <td>
                <input type="number" name="num_gia" value="<?php echo $gia_sp ?>">
            </td>
        </tr>
        <tr>
            <td>Số lượng</td>
            <td>
                <input type="number" name="num_sl" value="<?php echo $soluong ?>">
            </td>
        </tr>
        <tr>
            <td>Hãng</td>
            <td>
                <input type="text" name="txt_hang" value="<?php echo $hangsp ?>">
            </td>
        </tr>
        <tr>
            <td>Bảo hành</td>
            <td>
                <input type="text" name="txt_baohanh" value="<?php echo $baohanh ?>">
            </td>
        </tr>
        <tr>
            <td>Hình ảnh</td>
            <td>
                <input type="file" name="img_hinhanh">
                <img src="img/<?php echo $hinhanh ?>" width="100">
            </td>
        </tr>
        <tr>
            <td>Ghi chú</td>
            <td>
                <input type="text" name="txt_ghichu" value="<?php echo $note  ?>">
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <input type="submit" value="OK">
                <input type="reset" value="Reset">
            </td>
        </tr>
        </table>
    </form>
</body>
</html>