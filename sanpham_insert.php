<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $name_sp = $_POST["txt_tensp"];
        $gia_sp = $_POST["num_gia"];
        $soluong = $_POST["num_sl"];
        $hangsp = $_POST["txt_hang"];
        $baohanh = $_POST["txt_baohanh"];
        $note = $_POST["txt_ghichu"];

        $uploadDir_img_hinhanh = "img/";
        // $hinhanh = $_POST["img_hinhanh"];
        $file_tmp = isset($_FILES['img_hinhanh']['tmp_name']) ? $_FILES['img_hinhanh']['tmp_name'] : ""; 
        $file_name = isset($_FILES['img_hinhanh']['name']) ? $_FILES['img_hinhanh']['name'] : ""; 
        
        $dmyhis = date("Y").date("m").date("d").date("H").date("i").date("s");
        $file__name__=$dmyhis.$file_name;
        copy($file_tmp, $uploadDir_img_hinhanh.$file__name__);

        $conn = mysqli_connect("localhost", "root", "") or die ("Khong the ket noi CSDL");
        mysqli_select_db($conn, "quanlyshopdt");

        $sql_insert = "INSERT INTO `sanpham` (`id_SP`, `tenSP`, `gia`, `sl`, `hang`, `ghiChu`, `baoHanh`, `hinhanh`) 
                       VALUES (NULL, '$name_sp', '$gia_sp', '$soluong', '$hangsp', '$note', '$baohanh', '$file__name__');";

        mysqli_query($conn, $sql_insert);
        header("Location: sanpham.php");
    ?>
</body>
</html>