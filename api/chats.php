<?php

header("Content-Type: application/json");

include 'config.php';

$result = mysqli_query($conn,
    "SELECT * FROM chats
     ORDER BY created_at DESC
     LIMIT 5"
);

$data = [];

while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}

echo json_encode($data);