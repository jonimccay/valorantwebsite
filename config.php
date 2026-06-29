<?php
define('API_BASE', 'https://valorant-api.com/v1');

function api_get($endpoint) {
    $url = API_BASE . $endpoint;
    $response = file_get_contents($url);
    if ($response === false) return null;
    return json_decode($response, true);
}
?>