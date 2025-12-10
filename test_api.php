<?php

$url = "http://store.tt/api/v1/auth/logout";

$token = "1|UnBRRCsUe5UEBABNkc1qzhOLNRL6gnQBGIdlWBZK65ce5b84";

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_HTTPHEADER => [
        "Accept: application/json",
        "Authorization: Bearer {$token}",
    ],
]);

$response = curl_exec($curl);
$error = curl_error($curl);

curl_close($curl);

echo "<pre>";
echo "Response:\n$response\n\n";
echo "Error:\n$error\n";
echo "</pre>";
