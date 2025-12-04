<?php
// Directory to store uploaded images
$target_dir = 'uploads/';
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

// Create uploads directory if it doesn't exist
if (isset($_POST['submit'])) {
    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);

    if($check !== false){
        if(file_exists($target_file)){
            echo "Sorry, file is already exists.";
            $uploadOk = 0;1
        }elseif($_FILES["fileToUpload"]["size"] > 500000){
            echo "Sorry, your file is too large.";
            $uploadOk = 0;
        }elseif(!in_array($imageFileType,["jpg","png","gif","jpeg"])){
            echo "Sorry, only JPG , JPEG , GIF, PNG files are allowed.";
            $uploadOk = 0;
        }else{
            echo "File in image -" . $check["mime"] . ".";
            $uploadok = 1;
        }

    }else{
        echo "File is not an image -";
        $uploadok = 0;
    }
}

?>