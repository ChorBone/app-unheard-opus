<?php

declare(strict_types=1);
$baseurl = 'https://api.openopus.org/composer/list/epoch/';
$epochs = ['Medieval','Renaissance','Baroque','Classical','Early%20Romantic','Romantic','Late%20Romantic','20th%20Century','Post-War'];

$fp = fopen("composersList.csv","w");
$header = ["id","name","completename","epoch","birth","death","portrait"];
fputcsv($fp,$header,',','"','\\');
fclose($fp);

$fp = fopen("composersList.csv","a");
foreach($epochs as $epoch){
    $url = $baseurl.$epoch.'.json';

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,   // 出力を文字列で受け取る
        CURLOPT_TIMEOUT        => 10,     // タイムアウト（秒）
        CURLOPT_FOLLOWLOCATION => true,   // リダイレクトを追従
        CURLOPT_USERAGENT      => 'PHP-OpenOpus-Client/1.0',
    ]);

    $rawBody = curl_exec($ch);

    if ($rawBody === false) {
        $error = curl_error($ch);
        curl_close($ch);
        fwrite(STDERR, "cURLエラー: {$error}\n");
        exit(1);
    }

    $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // 第2引数を true にすると連想配列（array）になる
    $data = json_decode($rawBody, true);

    // API側のstatus確認
    $apiSuccess = strtolower((string) ($data['status']['success'] ?? ''));
    if ($apiSuccess !== 'true') {
        fwrite(STDERR, "API側でエラーが返されました。\n");
        exit(1);
    }

    foreach ($data['composers'] ?? [] as $composer) {
        $row = [
            $composer['id'] ?? '',
            $composer['name'] ?? '',
            $composer['complete_name'] ?? '',
            $composer['epoch'] ?? '',
            $composer['birth'] ?? '',
            $composer['death'] ?? "null",
            $composer['portrait'] ?? '',
        ];
        fputcsv($fp,$row,',','"','\\');
    }
}
fclose($fp);