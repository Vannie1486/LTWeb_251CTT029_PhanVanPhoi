<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $nam = 2026;
    $thang = 2;
    $nhuan = false;
    if ($nam % 400 == 0 || ($nam % 4 == 0 && $nam % 100 != 0)) {
        $nhuan = true;
    }
    if ($nhuan == true) {
        echo "ngày trong tháng: ", 29;
    } else {
        echo "ngày trong tháng: ", 28;
    }
    ?>
</body>

</html>