<?php

$secret = "0x4AAAAAACrSuoy8Q1UF8t7p_mzfvYj311Y";

$token = $_POST["cf-turnstile-response"] ?? "";

$verify = curl_init();
curl_setopt($verify, CURLOPT_URL, "https://challenges.cloudflare.com/turnstile/v0/siteverify");
curl_setopt($verify, CURLOPT_POST, true);
curl_setopt($verify, CURLOPT_POSTFIELDS, http_build_query([
    "secret" => $secret,
    "response" => $token
]));
curl_setopt($verify, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($verify);
curl_close($verify);

$data = json_decode($response, true);

if ($data["success"]) {
    echo "OK";
} else {
    echo "Błąd Turnstile!";
}
