
<?php
$item = "JavaScript";
$item = "PHP";
echo $item;
//変数
?>

<?php
const FELANGUAGE = "vue.js";
echo FELANGUAGE; 
//定数は固定値、書き換えられない?>

<?php
echo 20;
echo "こんにちは"; 
//整数は囲まない、文字列は「’」か「”」で囲む?>

<?php
$name1 = "Sato" . "Taro";
$name2 = "Tanaka";
$last_name = "Yamada";
$first_name = "Saburo";

echo $name1;
echo "<br />";
echo $name2 . "Jiro";
echo "<br />";
echo $last_name . $first_name;

//<br>は改行
//連結演算子「.」文字列や変数をくっつける?>
<?php
$name = "Tanaka";
$last_name = "Yamada";
$first_name = "Saburo";

echo $name . "Jiro";
echo $last_name . $first_name;?>