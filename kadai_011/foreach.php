<?php
// Step2. 連想配列を作成する
$vegetable = [
    "名前" => "玉ねぎ",
    "値段" => 200,
    "産地" => "北海道"
];

// Step3. foreach文でキーと値を出力する
foreach ($vegetable as $key => $value) {
    echo $key . ":" . $value . "<br>";
}
?>