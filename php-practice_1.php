<?php
// Q1 変数と文字列

$name = '園原';

echo '私の名前は「' . $name . '」です。';

// Q2 四則演算

$num = 5 * 4;

echo $num;
echo $num / 2;

// Q3 日付操作
date_default_timezone_set('Asia/Tokyo');
$time = date("Y年m月d日 H時i分s秒");
echo '現在時刻は、' . $time . 'です';


// Q4 条件分岐-1 if文
$device = '使用OSは、macです。';

if ($device == '使用OSは、Windowsです') {
  echo '使用OSは、Windowsです';
} else {
  echo ($device == '使用OSは、macです。') ? '使用OSは、macです。' : 'どちらでもありません。';
}

// Q5 条件分岐-2 三項演算子
$age = 21;
$people = ($age < 18) ? '未成年です' : '大人です';
echo $people;

// Q6 配列
$city = ['東京都', '神奈川県', '群馬県', '栃木県', '千葉県', '茨城県', '埼玉県'];
echo $city[3] . 'と' . $city[4] .  'は関東地方の都道府県です。';

// Q7 連想配列-1
$city = [
  '東京都' => '新宿区',
  '神奈川県' => '横浜市',
  '千葉県' => '千葉市',
  '埼玉県' => 'さいたま市',
  '栃木県' => '宇都宮市',
  '群馬県' => '前橋市',
  '茨城県' => '水戸市'
];

foreach ($city as $captal) {
  echo $captal . "\n";
}

// Q8 連想配列-2
$city = [
  '東京都' => '新宿区',
  '神奈川県' => '横浜市',
  '千葉県' => '千葉市',
  '埼玉県' => 'さいたま市',
  '栃木県' => '宇都宮市',
  '群馬県' => '前橋市',
  '茨城県' => '水戸市'
];

if (array_key_exists($x = "埼玉県", $city)) {
  echo $x . 'の県庁所在地は、' . $city[$x] . 'です';
}


// Q9 連想配列-3

//配列の追加代入で
$city = [
  '東京都' => '新宿区',
  '神奈川県' => '横浜市',
  '千葉県' => '千葉市',
  '埼玉県' => 'さいたま市',
  '栃木県' => '宇都宮市',
  '群馬県' => '前橋市',
  '茨城県' => '水戸市',
];

$city['北海道'] = '札幌市';
$city['兵庫県'] = '神戸市';
var_dump($city);

$kanto = ['東京都', '神奈川県', '千葉県', '埼玉県', '栃木県', '群馬県', '茨城県'];

foreach ($city as $pref => $capital) {
  if (in_array($pref, $kanto)) {
    echo $pref . 'の県庁所在地は' . $capital . 'です' . "\n";
  } else {
    echo $pref . 'は関東地方ではありません。' . "\n";
  }
}

// Q10 関数-1
function hello($name = '渋谷')
{
  return $name . 'さん、こんにちは';
}

echo hello();
echo hello('園原');


// Q11 関数-2
function calcTaxInPrice($price)
{
  $taxInPrice = $price + $price / 10;
  return $taxInPrice;
}

$price = 1000;
$taxInPrice = calcTaxInPrice($price);
echo $price . '円の商品の税込価格は' . $taxInPrice . 'です';

// Q12 関数とif文

function distingishNum($num)
{
  if ($num % 2 == 0) {
    return $num . 'は偶数です。';
  } else {
    return $num . 'は奇数です。';
  }
}
echo distingishNum(11);
echo distingishNum(24);

// Q13 関数とswitch文

function evaluateGrade($score)
{
  switch ($score) {
    case 'A':
    case 'B':
      echo '合格です' . "\n";
      break;

    case 'C':
      echo '合格ですが追加課題があります' . "\n";
      break;

    case 'D':
      echo '不合格です' . "\n";
      break;

    default:
      echo '判定不明です。講師に問い合わせてください。' . "\n";
      break;
  }
}
echo evaluateGrade('A');
echo evaluateGrade('F');
