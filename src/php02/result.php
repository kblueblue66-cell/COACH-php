<?php

require_once('functions/search_city_time.php');
//サーチシティタイムから関数を一回だけ読み込む
$tokyo = searchCityTime('東京');
//関数の呼び出し　引数は東京
$city = htmlspecialchars($_GET['city'], ENT_QUOTES);
//index.phpで選ばれた国の情報をGETする記述、name属性はcityなので[]にはcityを記述それを$cityに代入
$comparison = searchCityTime($city);//選ばれた国を関数を呼び出して処理する

?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>World Clock</title>
  <link rel="stylesheet" href="css/sanitize.css">
  <link rel="stylesheet" href="css/common.css">
  <link rel="stylesheet" href="css/result.css">
</head>

<body>
  <header class="header">
    <div class="header__inner">
      <a class="header__logo" href="/php02/index.php">
        World Clock
      </a>
    </div>
  </header>

  <main>
    <div class="result__content">
      <div class="result-cards">
        <div class="result-card">
          <div class="result-card__img-wrapper">
            <img class="result-card__img" src="img/<?php echo $tokyo['img']?>" alt="国旗">
          </div>
          <div class="result-card__body">
            <p class="result-card__city">
              <?php echo $tokyo['name']?>
            </p>
            <p class="result-card__time">
              <?php echo $tokyo['time']?>
            <!--$tokyoで関数の呼び出しをしているので
            img,name,timeをそれぞれ対応する場所にechoで呼び出す-->
            </p>
          </div>
        </div>
        <div class="result-card">
          <div class="result-card__img-wrapper">
            <img class="result-card__img" src="img/<?php echo $comparison['img']?>" alt="国旗">
          </div>
          <div class="result-card__body">
            <p class="result-card__city">
              <?php echo $comparison['name']?>
            </p>
            <p class="result-card__time">
              <?php echo $comparison['time']?>
              <!--$comparisonは選ばれた国で関数の呼び出し-->
            </p>
          </div>
        </div>
      </div>
    </div>
  </main>
</body>

</html>
