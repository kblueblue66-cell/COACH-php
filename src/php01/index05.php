<?php
$a = 5;
//if（条件）{成り立つ場合の処理}
if ($a === 5) {
echo "\$aは5です";
/*「\」バックスラッシュ
"\$aは5です": この文字列はダブルクォーテーションで囲まれているため、\$aという部分はエスケープシーケンスとして処理され、そのまま$aと表示されます。もし\$がない場合、$aは変数として解釈されてその値が出力されてしまいます。
Mac: option + ¥ キーを押すと「\」が入力される場合があります。*/
}?>
<br>
<?php
$a = 7;
if($a == 5){echo "\$aは5です";}
else{echo "\$aは5以外です";} ?>
<br>
<?php
$a=7;
if($a == 5){echo "\$aは5です";}
elseif($a == 7){echo "\$aは7です";}
/*if-else if-else の流れ
if: 最初の条件を評価します。

条件がtrueなら、そのブロック内のコードを実行し、全体を終了します。
条件がfalseなら、次のelse ifに進みます。

else if: 前のifやelse ifの条件がすべてfalseだった場合に、この条件を評価します。
条件がtrueなら、そのブロック内のコードを実行し、全体を終了します。
条件がfalseなら、次のelse ifまたはelseに進みます。

else: すべてのifとelse ifの条件がfalseだった場合にのみ実行されます。これは省略可能です。*/
else{echo "\$aは5と7以外です";}?>

<?php
/*switch構文
$people = "Saburo";

switch ($people){
case "Taro":
echo "太郎です";
break; breakは、一致するcaseが見つかった後、switch文の実行を終了させます。breakがない場合、PHPは次のcaseのコードも引き続き実行してしまいます（これをフォールスルーと呼びます）。
case:"Jiro";
echo "次郎です";
break;
case:"Saburo"
echo "三郎です"
break;
default:: すべてのcaseが一致しなかった場合に実行されるコードブロックです。これは省略可能です。
} */?>
<br>
<?php
//三項演算子
$a = 7;
$result/*変数名はなんでもいい*/= ($a > 5)? "TRUE": "FALSE";
echo $result;?>

<?php
