<?php

header("Content-Type: application/json");

include 'config.php';

$data = json_decode(file_get_contents("php://input"), true);

$chat_id = $data['chat_id'];
$message = trim($data['message']);

if(empty($message)){
    echo json_encode([
        "status" => false,
        "message" => "Pesan kosong"
    ]);
    exit;
}

# SIMPAN PESAN USER

$stmt = mysqli_prepare($conn,
    "INSERT INTO messages(chat_id, sender, message)
     VALUES(?, 'user', ?)"
);

mysqli_stmt_bind_param($stmt, "ss", $chat_id, $message);

mysqli_stmt_execute($stmt);

# CEK CHAT SUDAH ADA ATAU BELUM

$check = mysqli_query($conn,
    "SELECT * FROM chats WHERE chat_id='$chat_id'"
);

if(mysqli_num_rows($check) == 0){

    # BUAT TITLE DARI PESAN PERTAMA

    $title = substr($message, 0, 30);

    $stmt2 = mysqli_prepare($conn,
        "INSERT INTO chats(chat_id, title)
         VALUES(?, ?)"
    );

    mysqli_stmt_bind_param($stmt2, "ss", $chat_id, $title);

    mysqli_stmt_execute($stmt2);
}

echo json_encode([
    "status" => true
]);