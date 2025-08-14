<?php
require 'vendor/autoload.php';

$settings = [
    'app_info' => [
        'api_id' => 21058941,
        'api_hash' => 'b96b0ddb4c3659ef718398ca49172dd6',
    ]
];

$MadelineProto = new \danog\MadelineProto\API('session.madeline', $settings);
$MadelineProto->start();

$names = [
    "Doniyor Adashev",
    "Adashev",
    "Doniyor"
];

$index = 0;

while (true) {
    // Online holatda ushlab turish
    $MadelineProto->account->updateStatus(['offline' => false]);

    // Nickni almashtirish
    $current_name = $names[$index];
    $MadelineProto->account->updateProfile([
        'first_name' => $current_name,
        'last_name' => ''
    ]);

    echo "Online, nickname: $current_name\n";

    // Keyingi ismga o'tish
    $index = ($index + 1) % count($names);

    // 1 daqiqa kutish
    sleep(60);
}