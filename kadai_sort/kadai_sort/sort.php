<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>PHP基礎編</title>
</head>

<body>
    <p>
        <?php

        // 独自のソート関数
        function sort_2way($array, $order)
        {
            if ($order === TRUE) {
                // 昇順
                sort($array);
                echo "昇順ソート<br>";
            } else {
                // 降順
                rsort($array);
                echo "降順ソート<br>";
            }

            // ソート後の配列を表示
            foreach ($array as $value) {
                echo $value . "<br>";
            }

            echo "<br>";
        }

        // ソートする配列を宣言
        $nums = [15, 4, 18, 23, 10];

        // 昇順ソート
        sort_2way($nums, TRUE);

        // 降順ソート
        sort_2way($nums, FALSE);

        ?>
    </p>
</body>

</html>