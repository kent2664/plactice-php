<?php 
date_default_timezone_set("America/Vancouver");
echo date("H:i:s") . ",<br>";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["username"];
    $email = $_POST["email"];
    echo "Data received via POST:<br>";
    echo "username: ". htmlspecialchars($username) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
}elseif($_SERVER["REQUEST_METHOD"] == "GET"){
    $username = $_GET["username"];
    $email = $_GET["email"];
    echo "Data received via GET:<br>";
    echo "username: ". htmlspecialchars($username) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
}elseif($_SERVER["REQUEST_METHOD"]==="PUT"){
    $rawbody = file_get_contents("php://input");
    $data = json_decode($rawBody);
    if(isset($data->title)){
        echo $data->title;
    }else{
        http_response_code(406);
        echo "no title presents";
    }

}else{
    echo "Unsupported request method.";
}
?>