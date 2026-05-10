<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header("Content-Type: application/json");

include 'config.php';

$data = json_decode(file_get_contents("php://input"), true);

$chat_id = $data['chat_id'];
$message = trim($data['message']);

# API KEY OPENROUTER

$apiKey = "API_KAMU";

# AMBIL 10 CHAT TERAKHIR

$history = [];

$history[] = [
    "role" => "system",
    "content" => "Kamu adalah teman ngobrol Roji.
    Balas singkat, natural, santai, seperti manusia chatting.
    Jangan terlalu panjang.
    Maksimal 2 kalimat.
    Panggil user dengan nama Roji."
];

$result = mysqli_query($conn,
    "SELECT * FROM messages
     WHERE chat_id='$chat_id'
     ORDER BY created_at ASC
     LIMIT 10"
);

while($row = mysqli_fetch_assoc($result)){

    $role = $row['sender'] == 'user'
        ? 'user'
        : 'assistant';

    $history[] = [
        "role" => $role,
        "content" => $row['message']
    ];
}

# TAMBAH PESAN BARU USER

$history[] = [
    "role" => "user",
    "content" => $message
];

# REQUEST KE OPENROUTER

$postData = [
    "model" => "deepseek/deepseek-chat",
    "messages" => $history,
    "max_tokens" => 60,
    "temperature" => 0.9
];

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL,
    "https://openrouter.ai/api/v1/chat/completions"
);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $apiKey,
    "Content-Type: application/json"
]);

curl_setopt($ch, CURLOPT_POSTFIELDS,
    json_encode($postData)
);

$response = curl_exec($ch);

curl_close($ch);

$result = json_decode($response, true);

$reply = $result['choices'][0]['message']['content']
    ?? "iyaa rojii";

# SIMPAN BALASAN BOT

$stmt = mysqli_prepare($conn,
    "INSERT INTO messages(chat_id, sender, message)
     VALUES(?, 'bot', ?)"
);

mysqli_stmt_bind_param($stmt, "ss", $chat_id, $reply);

mysqli_stmt_execute($stmt);

echo json_encode([
    "reply" => $reply
]);