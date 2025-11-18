<?php
include "inc/connection.php";

$subscription = json_decode(file_get_contents('php://input'), true);

if (!isset($subscription['endpoint'])) {
    echo 'Error: not a subscription';
    return;
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'POST':
		$subserialvalue = serialize($subscription);
		mysqli_query($conn, "insert into subscribe_noti (subvalue) values ('$subserialvalue')") or die (mysqli_error($conn));
        break;
	case 'PUT':
        // update the key and token of subscription corresponding to the endpoint
        break;
    case 'DELETE':
        $subserialvalue = serialize($subscription);
		mysqli_query($conn, "delete from subscribe_noti where subvalue = '$subserialvalue'") or die (mysqli_error($conn));
        break;
    default:
        echo "Error: method not handled";
        return;
}