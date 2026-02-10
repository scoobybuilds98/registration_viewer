<?php
// Replace with your actual Dropbox App key and secret
$appKey = 'sgybhx6dqx0e2sd';
$appSecret = 'cjf878cmt8m7ozy';

// Step 1: Generate authorization URL
$authUrl = "https://www.dropbox.com/oauth2/authorize?client_id=$appKey&response_type=code&token_access_type=offline&redirect_uri=http://localhost";
echo "Go to the following URL and authorize the app:\n\n$authUrl\n\n";
echo "After authorization, you will be redirected to a page with a code in the URL like:\n";
echo "http://localhost/?code=YOUR_AUTHORIZATION_CODE\n\n";
echo "Copy the code and paste it below:\n\n";

echo "Enter the code: ";
$code = trim(fgets(STDIN));

// Step 2: Exchange code for refresh token
$ch = curl_init("https://api.dropboxapi.com/oauth2/token");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_USERPWD, "$appKey:$appSecret");
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'code' => $code,
    'grant_type' => 'authorization_code',
    'redirect_uri' => 'http://localhost'
]));

$response = curl_exec($ch);
if (curl_errno($ch)) {
    die("Curl error: " . curl_error($ch));
}
curl_close($ch);

$data = json_decode($response, true);
if (isset($data['refresh_token'])) {
    echo "\n✅ Your refresh token:\n\n" . $data['refresh_token'] . "\n\n";
    echo "Save this. You will use it in auth.php.\n";
} else {
    echo "\n❌ Error retrieving refresh token:\n\n";
    print_r($data);
}
