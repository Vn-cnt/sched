<?php

header("Content-Type: application/json");

// Database connection
$host = "127.0.0.1";
$dbname = "v_map";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);

if($conn->connect_error){
    die(json_encode([
        "success"=>false,
        "message"=>"Database connection failed."
    ]));
}

$data = json_decode(file_get_contents("php://input"), true);

$date = $data["available_date"] ?? "";
$time = $data["available_time"] ?? "";
$activity = $data["activity"] ?? "";
$note = $data["additional_note"] ?? "";

$stmt = $conn->prepare("
    INSERT INTO date_requests
    (available_date, available_time, activity, additional_note)
    VALUES (?,?,?,?)
");

$stmt->bind_param("ssss", $date, $time, $activity, $note);

if($stmt->execute()){

    echo json_encode([
        "success"=>true
    ]);

}else{

    echo json_encode([
        "success"=>false,
        "message"=>"Failed to save response."
    ]);

}

$stmt->close();
$conn->close();