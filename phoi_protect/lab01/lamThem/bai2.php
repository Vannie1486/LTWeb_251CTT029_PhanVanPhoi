<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $canNang = 59;
    $chieuCao = 1.67;
    $BMI = $canNang / ($chieuCao * $chieuCao);
    echo "Cân nặng: $canNang kg", "<br>";
    echo "Chiều cao: $chieuCao m", "<br>";
    echo "Cân nặng: ", number_format($BMI, 2), "<br>";
    if ($BMI < 18.5) {
        echo "Xếp loại: Gầy";
    } else if ($BMI < 24) {
        echo "Xếp loại: bình thường";
    } else {
        echo "Xếp loại: péo";
    }

    ?>
</body>

</html>