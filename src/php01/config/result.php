<?php
$my_name = htmlspecialchars($_POST["my_name"], ENT_QUOTES);
$choices = htmlspecialchars($_POST["choices"],ENT_QUOTES);
$number = htmlspecialchars($_POST["number"],ENT_QUOTES);

print "私の名前は、".$my_name."<br>";
print "ご希望の商品は、".$choices."<br>";
print "注文数は、". $number;

/*
$_POST['キー名']という形式で、フォームで設定したname属性に対応する値を取得します。

htmlspecialchars(): ユーザーが入力したデータに含まれる可能性のあるHTMLの特殊文字（例: <や>）を、ブラウザでただの記号として表示される文字に変換します。

例: <script>を&lt;script&gt;に変換

ENT_QUOTES: "（ダブルクォート）だけでなく、'（シングルクォート）も変換の対象に含めるように指定しています。

print: 指定された文字列を画面に出力する関数です。

. (ドット): PHPでは、この記号は文字列の連結に使われます。固定の日本語テキストと、変数に入っているユーザーからのデータを結合しています。*/?>