<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    if (1 == "1") {
        echo "cặp 1: 1 == ", "<br>";
    }
    if (1 === "1") {
        echo "cặp 2: 1 === ", "<br>";
    }
    if (1 == true) {
        echo "cặp 3: 1 == ", "<br>";
    }
    if (1 === true) {
        echo "cặp 4: 1 === ", "<br>";
    }

    if (0 == false) {
        echo "cặp 5: 1 == ", "<br>";
    }
    if (0 === false) {
        echo "cặp 6: 1 === ", "<br>";
    }

    if (null == "") {
        echo "cặp 7: 1 == ", "<br>";
    }
    if (null === "") {
        echo "cặp 8: 1 === ", "<br>";
    }
    //So sánh == chỉ so sánh giá trị, còn so sánh === thì so sánh luôn cả kiểu dữ liệu
    ?>
</body>

</html>