<?php

// Foodクラス
class Food {
    private $name;
    private $price;

    // コンストラクタ
    public function __construct($name, $price) {
        $this->name = $name;
        $this->price = $price;
    }

    // priceを表示するメソッド
    public function show_price() {
        echo $this->price . "<br>";
    }
}

// Animalクラス
class Animal {
    private $name;
    private $height;
    private $weight;

    // コンストラクタ
    public function __construct($name, $height, $weight) {
        $this->name = $name;
        $this->height = $height;
        $this->weight = $weight;
    }

    // heightを表示するメソッド
    public function show_height() {
        echo $this->height . "<br>";
    }
}

// インスタンスを作成
$food = new Food("potato", 250);
$animal = new Animal("dog", 60, 5000);

// インスタンスを出力
print_r($food);
echo "<br>";

print_r($animal);
echo "<br>";

// メソッドを実行
$food->show_price();
$animal->show_height();

?>