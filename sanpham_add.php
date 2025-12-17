<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản phẩm</title>
</head>
<body>
    <form action="sanpham_insert.php" method="post" enctype="multipart/form-data">
        <table align="center" border="1">
        <tr>
            <td colspan="2" align="center">Thêm sản phẩm</td>
        </tr>
        <tr>
            <td>Tên sản phẩm</td>
            <td>
                <input type="text" name="txt_tensp">
            </td>
        </tr>
        <tr>
            <td>Giá</td>
            <td>
                <input type="number" name="num_gia">
            </td>
        </tr>
        <tr>
            <td>Số lượng</td>
            <td>
                <input type="number" name="num_sl">
            </td>
        </tr>
        <tr>
            <td>Hãng</td>
            <td>
                <input type="text" name="txt_hang">
            </td>
        </tr>
        <tr>
            <td>Bảo hành</td>
            <td>
                <input type="text" name="txt_baohanh">
            </td>
        </tr>
        <tr>
            <td>Hình ảnh</td>
            <td>
                <input type="file" name="img_hinhanh">
            </td>
        </tr>
        <tr>
            <td>Ghi chú</td>
            <td>
                <input type="text" name="txt_ghichu">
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