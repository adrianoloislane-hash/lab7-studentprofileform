<?php

function sanitize($data){

    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);

    return $data;
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    // VALIDATION
    if(
        empty($_POST["name"]) ||
        empty($_POST["gender"]) ||
        empty($_POST["yearLevel"]) ||
        empty($_POST["comments"])
    ){
        die("Please fill out all required fields.");
    }

    // SANITIZE
    $name = sanitize($_POST["name"]);
    $gender = sanitize($_POST["gender"]);
    $yearLevel = sanitize($_POST["yearLevel"]);
    $comments = sanitize($_POST["comments"]);

    // VALIDATE NAME
    if(!preg_match("/^[a-zA-Z\s]+$/", $name)){
        die("Student name should contain letters only.");
    }

    // CHECKBOX
    if(isset($_POST["skills"])){
        $skills = $_POST["skills"];
    }
    else{
        $skills = [];
    }

}
else{
    die("Invalid Request");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Submitted Information</title>

<style>

    body{
        margin:0;
        padding:0;
        font-family: Times New Roman, serif;
        background:black;
    }

    .result-container{
        width:600px;
        margin:80px auto;
        background:#f5f5f5;
        padding:40px;
        border-radius:20px;
        border:2px solid purple;
        box-shadow:0 4px 10px rgba(0,0,0,0.1);
    }

    h1{
        text-align:center;
        color:darkmagenta;
        font-size:50px;
        margin-bottom:40px;
    }

    .info-box{
        background:#ececec;
        padding:18px;
        border-radius:10px;
        margin-bottom:18px;
        font-size:22px;
    }

    .label{
        color:darkmagenta;
        font-weight:bold;
    }

    .btn{
        display:block;
        width:100%;
        text-align:center;
        background:darkmagenta;
        color:white;
        text-decoration:none;
        padding:15px;
        border-radius:10px;
        font-size:22px;
        margin-top:25px;
        transition:0.3s;
    }

    .btn:hover{
        background:#e60073;
    }

</style>

</head>
<body>

<div class="result-container">

    <h1>Submitted Information</h1>

    <div class="info-box">
        <span class="label">Name:</span>
        <?php echo $name; ?>
    </div>

    <div class="info-box">
        <span class="label">Gender:</span>
        <?php echo $gender; ?>
    </div>

    <div class="info-box">
        <span class="label">Year Level:</span>
        <?php echo $yearLevel; ?>
    </div>

    <div class="info-box">
        <span class="label">Programming Skills:</span>

        <?php

            if(count($skills) > 0){
                echo implode(", ", $skills);
            }
            else{
                echo "No skills selected";
            }

        ?>

    </div>

    <div class="info-box">
        <span class="label">Comments:</span>
        <?php echo $comments; ?>
    </div>

    <a href="collectingForm.php" class="btn">Back to Form</a>

</div>

</body>
</html>