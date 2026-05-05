<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "notes_api", 3307);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed"]));
}

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {

    case 'GET':
        if(isset($_GET['id'])) {
            $id = $_GET['id'];
            $result = $conn->query("SELECT * FROM notes WHERE id=$id");
        } else {
            $result = $conn->query("SELECT * FROM notes");
        }

        $data = [];
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);

        $stmt = $conn->prepare("INSERT INTO notes (title, author, datetime, body, classification) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss",
            $data['title'],
            $data['author'],
            $data['datetime'],
            $data['body'],
            $data['classification']
        );
        $stmt->execute();

        echo json_encode(["message" => "Note created"]);
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $_GET['id'];

        $stmt = $conn->prepare("UPDATE notes SET title=?, author=?, datetime=?, body=?, classification=? WHERE id=?");
        $stmt->bind_param("sssssi",
            $data['title'],
            $data['author'],
            $data['datetime'],
            $data['body'],
            $data['classification'],
            $id
        );
        $stmt->execute();

        echo json_encode(["message" => "Note updated"]);
        break;

    case 'DELETE':
        $id = $_GET['id'];
        $conn->query("DELETE FROM notes WHERE id=$id");

        echo json_encode(["message" => "Note deleted"]);
        break;
}
?>