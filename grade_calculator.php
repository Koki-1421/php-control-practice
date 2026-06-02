<?php 
echo "<h1>成績判定システム</h1>";
echo "<h2>【個別成績】</h2>";

//$studentsに複数配列を紐づけ（名前と得点の登録）
$students = [
    ["name" => "田中太郎", "score" => 85],
    ["name" => "佐藤花子", "score" => 92],
    ["name" => "鈴木一郎", "score" => 78],
    ["name" => "高橋美咲", "score" => 65], 
    ["name" => "伊藤健太", "score" => 58], 
];

//合格・不合格数、総得点の初期値を設定
$pass_count = 0;
$fail_count = 0; 
$total_score = 0;

//得点に対する評価を定義、個別結果を出力
foreach ($students as $student) {
    $score = $student["score"];
    if ($score >= 90) {
        $grade = "A"; $status = "優秀"; 
    } elseif ($score >= 80) {
        $grade = "B"; $status = "良好"; 
    } elseif ($score >= 70) {
        $grade = "C"; $status = "普通";
    } elseif ($score >= 60) {
        $grade = "D"; $status = "要努力";
    } else {
        $grade = "F"; $status = "不合格";
    } 
    
    echo $student["name"] . ":" . $student["score"] . "点 - 評価" . $grade . "<br>";
    
//60以上・未満を判別し、カウント
    if ($student["score"] >= 60) {
        $pass_count++;
    } else {
        $fail_count++;
    }
    
//個人の得点を総得点に加算
    $total_score += $student["score"];

}

//人数分加算された得点を、人数で割る
$average = $total_score / count($students);

echo "<h2>【統計情報】</h2>";

echo "合格者数:" . $pass_count . "人<br>";
echo "不合格者数:" . $fail_count . "人<br>";
echo "平均点:" . $average . "点<br>";




/*
function grade($score)
{ score >= 90
    return $A;

}
*/


/*
if($student["score"] >= 90) {
    return $evaluation = "A";
} elseif ($student["score"] >= 80) {
    return $evaluation = "B";
} else
*/


// 評価の判定
/*どうやら得点から判定をすぐするのではないらしい
if ($score >= 90) {
    return $evaluation => "A";
} elseif ($score >=80) {
    return "評価B";
} elseif ($score >=70) {
    return "評価C";
} elseif ($score >=60) {
    return "評価D";
} else {
    return "評価F";
}
*/
