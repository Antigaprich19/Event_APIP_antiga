<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once "../../config/database.php";
include_once "Event.php";

$db    = (new Database())->getConnection();
$event = new Event($db);
$data  = json_decode(file_get_contents("php://input"));

if (empty($data->id)||empty($data->title)||empty($data->date)||empty($data->time)||empty($data->location)||empty($data->organizer)||empty($data->category)||empty($data->status)) {
    http_response_code(400);
    echo json_encode(["status"=>"error","message"=>"All fields required."]);
    exit();
}

$event->id          = $data->id;
$event->title       = $data->title;
$event->description = isset($data->description) ? $data->description : "";
$event->date        = $data->date;
$event->time        = $data->time;
$event->location    = $data->location;
$event->organizer   = $data->organizer;
$event->category    = $data->category;
$event->status      = $data->status;

if ($event->update()) {
    http_response_code(200);
    echo json_encode(["status"=>"success","message"=>"Event updated."]);
} else {
    http_response_code(500);
    echo json_encode(["status"=>"error","message"=>"Failed to update."]);
}
?>
