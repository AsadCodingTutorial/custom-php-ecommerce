<?php
//generate a insert API using php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Access-Control-Allow-Headers:
Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
require_once '../config/Mysqli.php';
require_once '../config/Database.php';
require_once '../objects/Show.php';
$database = new Database();
$db = $database->getConnection();
$show = new Show($db);
$data = json_decode(file_get_contents("php://input"));
$show->id = $data->id;
$show->name = $data->name;
$show->description = $data->description;
$show->image = $data->image;
if ($show->update()) {
    http_response_code(200);
    echo json_encode(array("message" => "Show was updated."));
} else {
    http_response_code(503);
    echo json_encode(array("message" => "Unable to update show."));
}
?>
