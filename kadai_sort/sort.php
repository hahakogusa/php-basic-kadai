<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>PHP基礎編</title>
</head>

<body>
    <p><?php
$nums = [15, 4, 18, 23, 10];

function sortArray($array, $order) {
    if ($order == "asc") {
        sort($array);   // 昇順
    } else if ($order == "desc") {
        rsort($array);  // 降順
    }

    foreach ($array as $value) {
        echo $value . "<br>";
    }
}

echo "昇順<br>";
sortArray($nums, "asc");

echo "<br>降順<br>";
sortArray($nums, "desc");
?>
    </p>
</body>

</html>