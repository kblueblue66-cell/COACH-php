<?php
//引数と戻り値あり
function outputNumber($a)
{
    echo "引数の値は".$a."です";
    return;
}
outputNumber(2);
/*outputNumberで呼び出し、引数（２）が（$a）なので”引数の値は２です”という結果を返す（return)*/
?>
<br>
<?php
//引数と戻り値なし
function outputHello()
{
    echo"Hello world";
}
outputHello();
//関数であえす値がないときは、戻り値（return)は不要?>
<br>
<?php
//引数と戻り値あり
function text($number1, $number2)
{
$value = $number1 + $number2;
return  $value;
/*$valueで一次変数を定義して
可読性の向上: 複雑な計算を複数行に分けて行い、途中の結果に意味のある名前を付けておくことで、コードを読みやすくします。

デバッグの容易さ: 計算途中の値をチェックしたり、処理の最後にロギングしたりする場合に、一時変数が役立ちます。*/
}

$total = text(2, 4);
echo $total;?>

<br>

<?php
function cul($a,$b)
{echo $a + $b;
return;
}

cul(1,4);

/*答え
<?php
function addNumber($a, $b)
{
  $add = $a + $b;
  return $add;
}

$total = addNumber(2, 3);
print $total;

*/?>

<br>

<?php
//練習問題
function test($score1,$score2,$score3){
    $total_point = $score1 +$score2+$score3;
    if($total_point > 210){echo "合計点は".$total_point."なので合格です";}else{
        echo "合計点は".$total_point."なので不合格です";
    }
}
test(110,30,80);
/*答え
<?php
function exam($score1, $score2, $score3)
{
  $total = $score1 + $score2 + $score3;
  if ($total > 210) {
    echo $total . "点なので合格です";
  } else {
    echo $total . "点なので不合格です";
  }
}
echo (exam(80, 60, 90));
*/?>
<br>
<?php
//練習問題
//三角形
function tri($ver,$horizontal)
{$area = $ver * $horizontal / 2;
return $area;
}

$anser=tri(3,6);
echo $anser;?>
<br>
<?php
//四角形
function quad($ver,$horizontal)
{ return $ver * $horizontal;
}

echo quad(2,4);
?>
<br>
<?php
//台形
function trap($top,$bottom,$height){
    $area = ($top + $bottom) * $height / 2;
    return $area;
}
$anser = trap(3,6,4);
echo $anser;

/*<?php
答え
function getSquareArea($base, $height)
{
  return $base * $height;
}
function getTriangleArea($base, $height)
{
  return $base * $height / 2;
}
function getTrapezoidArea($upperBase, $lowerBase, $height)
{
  return ($upperBase + $lowerBase) * $height / 2;
}

echo getSquareArea(5, 5) . "\n";
echo getTriangleArea(7, 8) . "\n";
echo getTrapezoidArea(4, 5, 4);

*/