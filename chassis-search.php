<?php
require_once 'auth.php';

header('Content-Type: application/json');

if (!isset($_GET['trailer']) || empty($_GET['trailer'])) {
    echo json_encode(['error' => 'Missing trailer ID']);
    exit;
}

$trailerId = preg_replace('/[^0-9a-zA-Z]/', '', $_GET['trailer']);
$accessToken = getDropboxAccessToken();

function generateDropboxLink($accessToken, $path) {
    $url = 'https://api.dropboxapi.com/2/sharing/create_shared_link_with_settings';
    $data = json_encode(['path' => $path, 'settings' => ['requested_visibility' => 'public']]);

    $headers = [
        "Authorization: Bearer $accessToken",
        "Content-Type: application/json"
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $response = curl_exec($ch);
    $info = curl_getinfo($ch);
    curl_close($ch);

    $result = json_decode($response, true);

    if (isset($result['url'])) {
        // Convert to raw file link
        return str_replace("?dl=0", "?raw=1", $result['url']);
    }

    // If file doesn't exist, Dropbox returns error
    return null;
}

$response = [];

$regPath = "/Registration/$trailerId.pdf";
$cviPath = "/CVI/$trailerId.pdf";

$regLink = generateDropboxLink($accessToken, $regPath);
$cviLink = generateDropboxLink($accessToken, $cviPath);

if ($regLink) {
    $response['registration'] = $regLink;
}

if ($cviLink) {
    $response['cvi'] = $cviLink;
}

if (empty($response)) {
    echo json_encode(['error' => 'No documents found']);
    exit;
}

echo json_encode($response);
