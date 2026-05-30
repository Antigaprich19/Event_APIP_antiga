<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "Event.php";

$db    = (new Database())->getConnection();
$event = new Event($db);
$event->id = isset($_GET["id"]) ? $_GET["id"] : null;

if (!$event->id) { http_response_code(400); echo json_encode(["status"=>"error","message"=>"Missing ID."]); exit(); }

if ($event->readOne()) {
    http_response_code(200);
    echo json_encode(["status"=>"success","data"=>[
        "id"=>$event->id,"title"=>$event->title,"description"=>$event->description,
        "date"=>$event->date,"time"=>$event->time,"location"=>$event->location,
        "organizer"=>$event->organizer,"category"=>$event->category,"status"=>$event->status
    ]]);
} else {
    http_response_code(404);
    echo json_encode(["status"=>"error","message"=>"Event not found."]);
}
?>
