<?php

function verifyTurnstile($token)
{
    $secret = '0x4AAAAAAG7wpsBc_cwrs5589NygV23AtCE';

    if (!$secret || empty($token)) {
        return false;
    }

    $url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    $data = [
        'secret' => $secret,
        'response' => $token
    ];

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($data),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        return false;
    }

    $result = json_decode($response, true);

    return !empty($result['success']);
}