<?php

require_once "db.php";

header(
    "Content-Type: application/json"
);


$data =
    json_decode(
        file_get_contents("php://input"),
        true
    );


$clickId =
    filter_var(
        $data["click_id"] ?? null,
        FILTER_VALIDATE_INT
    );


if (!$clickId) {

    http_response_code(400);

    echo json_encode([
        "success" => false
    ]);

    exit;
}


$status =
    $data["status"] ?? "error";


$allowedStatuses = [
    "allowed",
    "denied",
    "error"
];


if (
    !in_array(
        $status,
        $allowedStatuses,
        true
    )
) {

    $status = "error";

}


$latitude =
    isset($data["latitude"])
    && is_numeric($data["latitude"])
    ? (float)$data["latitude"]
    : null;


$longitude =
    isset($data["longitude"])
    && is_numeric($data["longitude"])
    ? (float)$data["longitude"]
    : null;


$accuracy =
    isset($data["accuracy"])
    && is_numeric($data["accuracy"])
    ? (float)$data["accuracy"]
    : null;


$platform =
    substr(
        $data["platform"] ?? "",
        0,
        255
    );


$language =
    substr(
        $data["language"] ?? "",
        0,
        100
    );


$timezone =
    substr(
        $data["timezone"] ?? "",
        0,
        100
    );


$screenWidth =
    (int)(
        $data["screen_width"]
        ?? 0
    );


$screenHeight =
    (int)(
        $data["screen_height"]
        ?? 0
    );


$userAgent =
    substr(
        $_SERVER["HTTP_USER_AGENT"]
        ?? "",
        0,
        2000
    );


$ipAddress =
    $_SERVER["REMOTE_ADDR"]
    ?? "";


$mapsLink = null;


if (
    $latitude !== null
    &&
    $longitude !== null
) {

    $mapsLink =
        "https://www.google.com/maps?q="
        .
        urlencode(
            $latitude .
            "," .
            $longitude
        );

}



$sql = "
UPDATE ad_clicks

SET

latitude = ?,
longitude = ?,
accuracy = ?,
location_status = ?,
user_agent = ?,
platform = ?,
browser_language = ?,
timezone = ?,
screen_width = ?,
screen_height = ?,
maps_link = ?,
ip_address = ?

WHERE id = ?
";


$stmt =
    $conn->prepare($sql);


$stmt->bind_param(

    "dddsssssiissi",

    $latitude,
    $longitude,
    $accuracy,
    $status,
    $userAgent,
    $platform,
    $language,
    $timezone,
    $screenWidth,
    $screenHeight,
    $mapsLink,
    $ipAddress,
    $clickId

);


$stmt->execute();


echo json_encode([

    "success" => true,

    "maps_link" =>
        $mapsLink

]);

?>