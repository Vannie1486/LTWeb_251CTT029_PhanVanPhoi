<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $soA = 10;
        $soB= 5;
        $phepToan = "*";

        if ($phepToan == "+") {
            $ketQua = $soA + $soB;
            echo "<p>Kết quả: $soA + $soB = $ketQua</p>";
        } else if ($phepToan == "-") {
            $ketQua = $soA - $soB;
            echo "<p>Kết quả: $soA - $soB = $ketQua</p>";
        } else if ($phepToan == "*") {
            $ketQua = $soA * $soB;
            echo "<p>Kết quả: $soA x $soB = $ketQua</p>";
        } else {
            if ($soB == 0) {
                echo "Lỗi: Không thể chia cho 0";
            } else {
                $ketQua = $soA / $soB;
            echo "<p>Kết quả: $soA : $soB = $ketQua</p>";
            }
        }
    ?> 
    
</body>
</html>