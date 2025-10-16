<?php
//関数
function searchCityTime($city_name)
{//$city_nameには東京が格納
  require('config/cities.php');
//シティズから読み込む
  foreach ($cities as $city) {
//$citiesの中を一つずつの配列（＄city）に分解
    if ($city['name'] === $city_name)//もし$cityのname（東京）が一致した時のみ下の処理が行われる
    {
      $date_time = new DateTime('', new DateTimeZone($city['time_zone']));//時間を出す
      $time = $date_time->format('H:i');//この表記で
      $city['time'] = $time;
//$cityにtimeという値を追加し、それを$timeに代入
      return $city;
      //結果を返す
    }
  }
}

