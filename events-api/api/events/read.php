<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "Event.php";

$db    = (new Database())->getConnection();
$event = new Event($db);
$stmt  = $event->readAll();
$num   = $stmt->rowCount();
$arr   = [];

if ($num > 0) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $arr[] = [
            "id"          => $row["id"],
            "title"       => $row["title"],
            "description" => $row["description"],
            "date"        => $row["date"],
            "time"        => $row["time"],
            "location"    => $row["location"],
            "organizer"   => $row["organizer"],
            "category"    => $row["category"],
            "status"      => $row["status"]
        ];
    }
}
http_response_code(200);
echo json_encode(["status" => "success", "total" => $num, "data" => $arr]);
?>
