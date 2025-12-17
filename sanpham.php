<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sản phẩm</title>
</head>
<body>
    <?php  
    $conn = mysqli_connect("localhost", "root", "", "quanlyshopdt");

    $sql_select = "Select * from `sanpham`";
    $result = mysqli_query($conn,$sql_select);
    $tong_bg=mysqli_num_rows($result);

    $stt = 0;
    while($row = mysqli_fetch_object($result))
    {
        $stt++;
        $id_sp[$stt] = $row->id_SP;
        $name_sp[$stt] = $row->tenSP;
        $gia_sp[$stt] = $row->gia;
        $soluong[$stt] = $row->sl;
        $hangsp[$stt] = $row->hang;
        $baohanh[$stt] = $row->baoHanh;
        $hinhanh[$stt] = $row->hinhanh;
        $note[$stt] = $row->ghiChu;

    }
    ?>

    <table width = 1000 align="center" border="1">
        <tr>
            <th>STT</th>
            <th width = 250>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Hãng</th>
            <th>Bảo hành</th>
            <th>Hình ảnh</th>
            <th>Ghi chú</th>
            <th><a href="sanpham_add.php">Thêm sản phẩm</a></th>
        </tr>

        <?php
        for ($i=1; $i<=$tong_bg; $i++)
        {
        ?>
            <tr align="center">
                <td> <?php echo $i; ?></td>
                <!-- <td> <?php echo $id_sp[$i] ?></td> -->
                <td> <?php echo $name_sp[$i] ?></td>
                <td> <?php echo $gia_sp[$i] ?></td>
                <td> <?php echo $soluong[$i] ?></td>
                <td> <?php echo $hangsp[$i] ?></td>
                <td> <?php echo $baohanh[$i] ?></td>
                <td> <img src="img/<?php echo $hinhanh[$i]?>" width="50"> </td>
                <td> <?php echo $note[$i] ?></td>
                <td> <a href="sanpham_edit.php?idsp=<?php echo $id_sp[$i] ?>">Sửa</a> |
                     <a href="sanpham_del.php?idsp=<?php echo $id_sp[$i] ?>">Xóa</a></td>
            </tr>
        <?php
        }
	  ?>
      <tr>
      <td colspan="9" align="right">Có tổng số <?php echo $tong_bg?> sản phẩm</td>
      </tr>
    </table>
</body>
</html>