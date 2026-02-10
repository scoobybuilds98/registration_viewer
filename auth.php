<?php
// === Dropbox Credentials ===
// Replace with your actual credentials
define('DROPBOX_APP_KEY', 'sgybhx6dqx0e2sd');
define('DROPBOX_APP_SECRET', 'cjf878cmt8m7ozy');
define('DROPBOX_REFRESH_TOKEN', 'lQPI6sW103oAAAAAAAAAAQR-WftH7uS_ZSpm7BA4oqqqw7wUUdxF5wuecMoaAsAy');

// === Dropbox API Access Token Generator ===
function getDropboxAccessToken() {
    $ch = curl_init('https://api.dropboxapi.com/oauth2/token');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, DROPBOX_APP_KEY . ':' . DROPBOX_APP_SECRET);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'grant_type' => 'refresh_token',
        'refresh_token' => DROPBOX_REFRESH_TOKEN
    ]));
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);
    if (isset($data['access_token'])) {
        return $data['access_token'];
    } else {
        die('❌ Failed to get access token: ' . print_r($data, true));
    }
}
?>
