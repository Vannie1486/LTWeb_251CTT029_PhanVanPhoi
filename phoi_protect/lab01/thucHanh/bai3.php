<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $diemTB = 8.5;
    if ($diemTB < 0 || $diemTB > 10) {
        echo "Lỗi: Điểm không hợp lệ!";
    } else if ($diemTB >= 9.0) {
        echo "Xuất sắc!";
    } else if ($diemTB >= 8.0) {
        echo "Giỏi!";
    } else if ($diemTB >= 6.5) {
        echo "Khá!";
    } else if ($diemTB >= 5.0) {
        echo "Trung bình!";
    } else if ($diemTB < 5.0 && $diemTB >= 0) {
        echo "Chưa đạt!";
    }
    ?>
</body>

</html>