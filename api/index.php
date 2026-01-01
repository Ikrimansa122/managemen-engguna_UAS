<?php
include_once '../config/database.php';
include_once 'JwtHelper.php';

$request_method = $_SERVER["REQUEST_METHOD"];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode('/', $uri);

$resource = null;
$id = null;

if (isset($uri[3])) {
    $resource = $uri[3];
}
if (isset($uri[4])) {
    $id = $uri[4];
}

if ($resource !== 'users' && $resource !== 'login' && $resource !== 'register') {
    http_response_code(404);
    echo json_encode(["message" => "Resource not found"]);
    exit();
}

function verifyAuth() {
    $token = JwtHelper::getBearerToken();
    if ($token) {
        $payload = JwtHelper::decode($token);
        if ($payload) {
            return $payload;
        }
    }
    http_response_code(401);
    echo json_encode(["message" => "Unauthorized"]);
    exit();
}

if ($resource === 'login' && $request_method === 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    if(!empty($data->email) && !empty($data->password)){
        $query = "SELECT id, name, email, password FROM users WHERE email = :email LIMIT 0,1";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':email', $data->email);
        $stmt->execute();
        
        if($stmt->rowCount() > 0){
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if(password_verify($data->password, $row['password'])){
                $token_payload = [
                    "iss" => "localhost",
                    "aud" => "localhost",
                    "iat" => time(),
                    "exp" => time() + 3600,
                    "data" => [
                        "id" => $row['id'],
                        "name" => $row['name'],
                        "email" => $row['email']
                    ]
                ];
                $jwt = JwtHelper::encode($token_payload);
                http_response_code(200);
                echo json_encode(
                    [
                        "message" => "Successful login.",
                        "token" => $jwt,
                        "user" => $row['name']
                    ]
                );
            } else {
                http_response_code(401);
                echo json_encode(["message" => "Login failed."]);
            }
        } else {
             http_response_code(401);
             echo json_encode(["message" => "Login failed."]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Incomplete data."]);
    }

} elseif ($resource === 'register' && $request_method === 'POST') {
    $data = json_decode(file_get_contents("php://input"));

    if(
        !empty($data->name) &&
        !empty($data->email) &&
        !empty($data->password)
    ){
        $query = "INSERT INTO users SET name=:name, email=:email, password=:password";
        $stmt = $conn->prepare($query);

        $data->name = htmlspecialchars(strip_tags($data->name));
        $data->email = htmlspecialchars(strip_tags($data->email));
        $password_hash = password_hash($data->password, PASSWORD_BCRYPT);

        $stmt->bindParam(":name", $data->name);
        $stmt->bindParam(":email", $data->email);
        $stmt->bindParam(":password", $password_hash);

        if($stmt->execute()){
            http_response_code(201);
            echo json_encode(["message" => "User was created."]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "Unable to create user."]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Unable to create user. Data is incomplete."]);
    }

} elseif ($resource === 'users') {
    verifyAuth();

    if ($request_method === 'GET') {
        $query = "SELECT id, name, email, created_at FROM users";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($users);

    } elseif ($request_method === 'PUT' && $id) {
        $data = json_decode(file_get_contents("php://input"));
        
        $query = "UPDATE users SET name = :name, email = :email WHERE id = :id";
        if(!empty($data->password)){
             $query = "UPDATE users SET name = :name, email = :email, password = :password WHERE id = :id";
        }

        $stmt = $conn->prepare($query);

        $data->name = htmlspecialchars(strip_tags($data->name));
        $data->email = htmlspecialchars(strip_tags($data->email));
        
        $stmt->bindParam(':name', $data->name);
        $stmt->bindParam(':email', $data->email);
        $stmt->bindParam(':id', $id);
        
        if(!empty($data->password)){
            $password_hash = password_hash($data->password, PASSWORD_BCRYPT);
            $stmt->bindParam(':password', $password_hash);
        }

        if($stmt->execute()){
            http_response_code(200);
            echo json_encode(["message" => "User was updated."]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "Unable to update user."]);
        }

    } elseif ($request_method === 'DELETE' && $id) {
        $query = "DELETE FROM users WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id);

        if($stmt->execute()){
            http_response_code(200);
            echo json_encode(["message" => "User was deleted."]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "Unable to delete user."]);
        }
    } else {
        http_response_code(405);
        echo json_encode(["message" => "Method not allowed"]);
    }
}
?>
