<?php
//配列：数値
$people = array("Taro","Jir","Sab");

var_dump($people);
echo $people[0];
//ver_dump プログラムのデバッグ（バグを見つける作業）や、変数の内容を正確に確認したいときに非常に役立ちます。

?>

<br>
<?php
//連想配列：文字列
$people = [
    "person1" => "太郎",
    "person2" => "次郎",
    "age" => 30
];
echo $people["person1"];
echo $people["age"];
//配列よりも読みやすい、分かりやすい
?>

<br>
<?php
//多次元配列：配列の中に配列
$people =[//0行目
    ["name" => "太郎",
    "age" => 25,
    "gender" => "男性"
],//1行目
    ["name" => "花子",
    "age" => 30,
    "gender" => "女性"
],//2行目
    ["name" => "次郎",
    "age" => 35,
    "gender" => "男性"
    ]
];
echo $people[0]["name"];
/*呼び出す時は＄配列の[何行目]
[どの情報か]を指定する*/?>
<br>
<?php
//foreach文:配列の要素の数だけ処理を行う
$color = ["red","blue","green"];

foreach($color as $color){
    echo $color . "が好きです" . "<br>";
}

$people = [
    [
    "name" => "太郎",
    "age" => "25歳",
    "gender" => "men"
],
    [
    "name" => "次郎",
    "age" => "20歳",
    "gender" => "men"
],  [
    "name" => "花子",
    "age" => "16歳",
    "gender" => "women"
    ]
];

foreach($people as $person){echo $person["name"] ."(".$person["age"].$person["gender"].
")"."<br>";}
/*答え
<?php

$people = [
  ['Taro', 25, 'men'],
  ['Jiro', 20, 'men'],
  ['hanako', 16, 'women']
];

foreach ($people as $person) {
  echo $person[0] . '(' . $person[1] . '歳' . $person[2] . ')'. '<br />';
}*/
?>