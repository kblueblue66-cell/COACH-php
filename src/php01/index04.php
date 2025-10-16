
<?php
//算術演算子
$a = 15;
$b = 3;
$c = 10;

echo "$a"+"$b";
echo "$a"-"$b";
echo "$a"*"$b";
echo "$a"/"$b";
echo "$a"%"$c";?>

<br>
<?php
$a = 15;
$b = 3;
$c = 10;

$answer1 = $a + $b;//足す
$answer2 = $a - $b;//引く
$answer3 = $a * $b;//掛ける
$answer4 = $a / $b;//割る
$answer5 = $a % $c;//割った余り

echo $answer1;
echo "<br />";
echo $answer2;
echo "<br />";
echo $answer3;
echo "<br />";
echo $answer4;
echo "<br />";
echo $answer5;?>

<br>
<?php
//代入演算子
$a = 15;
$b = 3;
$c = 10;
$d = 5;
$e = "猫";
$f = "好き";

$a = $b;
$c += $d;
$e .= $f;
/* +=,-=,*=,/=,%=,計算して代入
.=は文字列を連結して代入*/

echo $a;
echo"<br>";
echo $c;
echo"<br>";
echo $e;
echo"<br>";
?>

<?php
//比較演算子
$a = 20;
$b = 5;
$c ="5";

echo $a > $b;
echo "<br>";
echo $b === $c;
/* ===は型も同じで等しい
!==は型も違うし等しくない
型はデータ型のこと*/?>

<?php
$a = 20;
$b = 5;
/*xor は、2つのオペランド（値）を比較し、どちらか片方だけがtrueである場合にtrueを返します。両方がtrueまたは両方がfalseの場合はfalseを返します。

&&とand,||とorは同じ扱いだが
論理演算子の優先順位は、&&と||がandとorの組み合わせより高いです。*/

echo ($a > 10 && $a <30);
echo "<br>";?>

<?php
//加算子と源算子
$a = $b = 10;
$c = $d = 5;

echo ++$a;//先に+1する（11)
echo "<br>";
echo $b++;//後に+1する(10)
echo "<br>";
echo --$c;//先に-1する(4)
echo "<br>";
echo $d--;//後に-1する(5)
echo "<br>";
echo $b;//この時は11になる
echo "<br>";
//±1の計算の時だけ省略して書けるる?>