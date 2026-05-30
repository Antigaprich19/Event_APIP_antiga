<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once "../../config/database.php";
include_once "Event.php";

$db    = (new Database())->getConnection();
$event = new Event($db);
$data  = json_decode(file_get_contents("php://input"));

if (empty($data->id)) {
    http_response_code(400);
    echo json_encode(["status"=>"error","message"=>"ID required."]);
    exit();
}

$event->id = $data->id;
if ($event->delete()) {
    http_response_code(200);
    echo json_encode(["status"=>"success","message"=>"Event deleted."]);
} else {
    http_response_code(500);
    echo json_encode(["status"=>"error","message"=>"Failed to delete."]);
}
?>
