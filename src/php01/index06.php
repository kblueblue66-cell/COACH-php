<?php
//繰り返し
for($a = 1; $a <= 5; $a++ ){
    echo $a*2 . "<br>";}
/*初期値が１で５以下までループする(条件式)、ループが一回実行する度＄aの値は１ずつ増える。
$a*2（処理）1*2,2*2,3*2,4*2,5*2と続く。*/
?>

<?php

$count = 0;
while($count < 20){//20までカウント
    $count += 1;//$countに1足すそうしないと0のまま永遠に続く
    echo $count ."<br>";//1~20+改行のループを出力
}?>

<?php 
//breakの使い方（回数が決まっている時有効）
$a = 0;
while($a < 10){//10までカウント
    if($a == 5){//もし＄aが5になったら
        break;//終了
    }
    echo $a;
    $a++;//$aにあとから1足していって出力して
}?>
<br>
<?php
//continueの使い方（決まった回数がない時有効）
$b = 0;
while($b < 10){//10までカウント
    if($b == 5){
        $b++;//$bが5になった時だけ
        continue;//残りの処理をスキップ（echo $b）して+更に1をする
    }
    echo $b;//$bが5ではない場合のみ続く
    $b++;//ループの最後に+1する
}?>
<br>
<?php

$count = 0;
while($count <= 100){//100までカウント
    if($count % 3 == 0 ){
        $count += 1;//+1して
        continue;//３の倍数の時はスキップ
    }
    if($count == 20){//20になったら終了
        break;
    }
    echo $count . "<br>";
    $count +=1 ;
}?>
<br>
<?php
//do...whileの使い方 少なくとも一回は実行される,while文だと一回も処理されない場合がある
$num = 0;
do {
    echo "num =" . $num . "<br>";
    $num++;
}while($num < 3 );

?>
<br>
<?php

for($a = 1; $a <= 50;$a++){
    if($a % 3 == 0){
        echo "Fizz"."<br>";
    }elseif($a % 5 == 0){
        echo "Buzz"."<br>";
    }elseif($a % 3 == 0 and $a % 5 == 0){
    //($a % 15 == 0)でも可
        echo "FizzBuzz"."<br>";
    }else{
        echo $a."<br>";
    }
}
//応用問題 答え
/* 
<?php
$Fizz = "Fizz";
$Buzz = "Buzz";
$FizzBuzz = "FizzBuzz";

for ($i = 1; $i <= 50; $i++) {
  if ($i % 15 == 0) {
    echo $FizzBuzz;
  } else if ($i % 3 == 0) {
    echo $Fizz;
  } else if ($i % 5 == 0) {
    echo $Buzz;
  } else {
    echo $i;
  }
}*/?>
<br>
<?php
//二重ループ
for($a = 1;$a < 6;$a++){
    for($b = 1;$b <6;$b++){
        echo "⚫︎";
    }
echo "<br>";
}
/*<?php
// 外側のループ: iの段（1から3まで）
for ($i = 1; $i <= 3; $i++) {
    
    // 内側のループ: かける数（1から3まで）
    for ($j = 1; $j <= 3; $j++) {
        $result = $i * $j;
        echo "{$i} x {$j} = {$result}\t"; // \t はタブで区切る
    }
    
    echo "\n"; // 内側のループが終わったら改行する
}
?>1 x 1 = 1	1 x 2 = 2	1 x 3 = 3	
2 x 1 = 2	2 x 2 = 4	2 x 3 = 6	
3 x 1 = 3	3 x 2 = 6	3 x 3 = 9	
*/?>
