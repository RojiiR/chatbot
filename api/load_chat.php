<?php

header("Content-Type: application/json");

include "config.php";

$chat_id = $_GET['chat_id'] ?? null;

if(!$chat_id){
    echo json_encode(["error" => "chat_id kosong"]);
    exit;
}

$result = mysqli_query($conn,
"SELECT * FROM messages 
 WHERE chat_id='$chat_id'
 ORDER BY created_at ASC"
);

$data = [];

while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}

echo json_encode($data);