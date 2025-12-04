<?php
// POST [username=>"Kaho",flag=>"scan|write|read",content="if the flag is write"]
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $dirName = $_REQUEST["username"];
        if(!file_exists("./data/$dirName")){
            mkdir("./data/$dirName");
        }
        $dirName = "./data/$dirName";
        switch($_REQUEST["flag"]){
            case "scan":
                $dirContent = scandir($dirName);
                $dirContent = array_diff($dirContent,['..','.']);
                print_r($dirContent);
                break;
            case "write":
                $fileName = date("Y-m-d H-i-s").".txt";
                $file = fopen("$dirName/$fileName","w") or die("Unable to create the file.");
                fwrite($file,$_REQUEST["content"]);
                echo "Content Saved:D";
                fclose($file);
                break;
            case "read":
                $fileName = $_REQUEST["content"];
                $file = fopen("$dirName/$fileName","r") or die("Unable to read the file.");
                $data = fread($file,filesize("$dirName/$fileName"));
                fclose($file);
                echo $data;
                break;
            case "delete":
                $fileName = $_REQUEST["content"];
                if(unlink("$dirName/$fileName")){
                    echo "$fileName deleted.";
                }else{
                    echo "$fileName not deleted.";
                }
                break;
            default:
                echo "Wrong FLAG!!! Seriously!!";
        }
    }else{
        echo "Bad request, don't do that again.";
    }
?>