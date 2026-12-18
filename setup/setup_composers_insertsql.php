<?php
declare(strict_types=1);

$inputfile = 'composersList.csv';
$in = fopen($inputfile, 'r');
$outputfile = 'sql/insert_composers.sql';
$out = fopen($outputfile,'w');

// 1行目（ヘッダー）を配列として取得
$header = fgetcsv($in, 0, ',', '"', '\\');
if ($header === false) {
    throw new RuntimeException('ヘッダー行がありません。');
}
fwrite($out,"BEGIN;\n\n");
fwrite($out,"INSERT INTO composers (id,name,completename,epoch,birth,death,portrait) VALUES\n");

//id列以外にシングルクォーテーションをつける必要がある。
//データ行を1行ずつ読み込み、ヘッダーと紐づけて連想配列にする
for ($row = null; ($row = fgetcsv($in, 0, ',', '"', '\\')) !== false;) {
    if ($row === [null]) {
        continue;
    }

    $array = array_combine($header, $row);
    $data = [
        "id" => "$array[id]",
        "name" => ""."$array[name]"."'",
        "completename" => ""."$array[completename]"."'",
        "epoch" => ""."$array[epoch]"."'",
        "birth" => ""."$array[birth]"."'",
        "death" => ""."$array[death]"."'",
        "portrait" => ""."$array[portrait]"."'"
    ];
    fwrite($out,'(');
    fwrite($out,implode(",'",$data));
    fwrite($out,')'.','."\n");
}

fwrite($out,'COMMIT;');
fclose($in);