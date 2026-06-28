<?php
session_start();
include('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = $_POST['refer'];

    switch ($data) {
        case "select":
            header("Location: view.php");
            echo "You selected view.";
            break;

        case "add":
            header("Location: insert.html");
            echo "You selected B.Tech.";
            break;

        case "delete":
            $name = (string)readline(" name: ");// <input type="text" >
            $sql = "DELETE FROM users WHERE NAME=$name";
            echo "You selected MCA.";
            break;

        case "updet":

            echo "No course selected!";
            break;
        default:
            echo "Invalid selection!";
    }

    // $stmt = $con->prepare($sql);
    
    
} else {
    header("Location: login.php");
    exit();
}

?>
   