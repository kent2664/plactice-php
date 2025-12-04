<?php 
$x = 13;
$hi = "Hi, how are you?";
$y = 13;
$fname = "Kenta";
$lname = "Yusa";
$fnamea = array("Peter","Ben","Toyota");
$cars = array("Volvo","BMW","Subaru");
$carsarray = array("brand" => "Food","model" => "Mustang","year" => 1964);
$newarray = array_diff($carsarray,["Mustang",1964]);
$age = array("35","37","43");
$char = "Hello World!";
$stringNum = "Hi, world!";
function test1(){
    $GLOBALS['y'] = $GLOBALS['x'] + $GLOBALS['y'];
    echo $GLOBALS['fname'];
    echo $GLOBALS['lname'];

}

function myTest(){
    static $x = 0;
    echo "This is $x";
    $x++;
}

function str_count(string $srcStr):int{
    // should return number of words within $srcStr
    $counter = 1;
    for($idx = 0; $idx < strlen($srcStr); $idx++){
        if($srcStr[$idx] == " "){
            $counter++;
        }
    }
    return $counter;

}

function find_str(string $srcStr,string $key):bool|int{
    $counter;
}

function add_five(&$value){
    $value += 5;
}

function sumMyNumbers(...$x){
    $n = 0;
    $len = count($x);
    for($i = 0; $i < $len; $i++){
        $n += $x[$i];
    }
    return $n;
}

function addNumbers(int $a, int $b){
    return $a + $b;
}

function displayNum(){
    $i = 0;
    while($i < 11){

        $i++;
        if($i % 2 != 0) continue;
        echo "<br>$i";

        // if($i % 2 == 0){
        //     echo "<br>$i";
        //     $i++;
        // }else{
        //     $i++;
        //     continue;
        // }
    }
}
myTest();
myTest();
myTest();
    echo "<h2>Hallo,world! ;D</h2>";
    //     echo $GLOBALS['fname'];
    // echo $GLOBALS['lname'];

    test1();
    echo $y;
    // echo str_replace("World","Dolly", $char);
    // print_r(explode(" ", $char));
    echo substr($char, -5, 3);
    echo substr($hi,  5, -3);

    $c = array_combine($fnamea,$age);
    print_r($c);
    unset($cars[1]);
    // array_splice($cars,1,1);
    print_r($newarray);
    echo str_count($hi);
    $num = 2;
    add_five($num);
    echo "<br><p>numnum$num</P>";

    $a = sumMyNumbers(5,2,6,2,7,7);
    echo "<br><p>thisthisthis $a</p><br>";

    echo addNumbers(5,5);
    $classes = [
        ["students" =>  ["John","Matt","Tini","shini"], "capacity" =>10],
        ["students"=> ["kaiki","Okinawa","Nelsi"],"capacity"=>10]];
    echo $classes[1]["students"][1];

    $providences =["ON" => ["Toronto","16,000,000"],"BC" => ["vancouver","5,650,000"],"QC" => ["Montreal","8,500,000"]];

    echo  $providences["ON"][0];
        displayNum();

        $colors = array("red", "green","blue","yellow");
        foreach($colors as &$x){
            if($x == "blue") $x = "pink";
        }


        var_dump($colors);

        foreach($_REQUEST as $key => $val){
            echo "<h4>$key : $val </h4><br>";
        }
    
    echo $_SERVER["REQUEST_METHOD"];
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        echo htmlspecialchars($_REQUEST["fname"]);
    }else{
        http_response_code(400);
        echo "bad request";
    }

    $d = mktime(11,14,54,8,12,2014);
echo "Created date is " . date("y-m-d h:i:sa", $d).  "<br>";

$d = strtotime("tomorrow");
echo date("Y-m-d h:i:sa", $d) . "<br>";

$d= strtotime("next Saturday");
echo date("Y-m-d h:i:sa", $d) . "<br>";

$d= strtotime("+3 Months");
echo date("Y-m-d h:i:sa", $d) . "<br>";

$file = fopen("./material.text","r");
echo fread($file, filesize("./material.text")) . ",<br>";
//fseek($file,0);
rewind($file);
echo fread($file, filesize("./material.text"));
fclose($file);


?>