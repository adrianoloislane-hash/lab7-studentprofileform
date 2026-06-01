<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Profile Form</title>

<style>

    body{
        margin:0;
        padding:0;
        font-family: Times New Roman, serif;
        background:black;
    }

    .form-container{
        width:600px;
        margin:60px auto;
        background:#f5f5f5;
        padding:40px;
        border-radius:20px;
        border:2px solid purple;
        box-shadow:0 4px 10px rgba(0,0,0,0.1);
    }

    h1{
        text-align:center;
        color:darkmagenta;
        font-size:45px;
        margin-bottom:35px;
    }

    label{
        font-size:20px;
        font-weight:bold;
        color:darkmagenta;
    }

    input[type="text"],
    select,
    textarea{
        width:100%;
        padding:15px;
        margin-top:10px;
        margin-bottom:20px;
        border:none;
        border-radius:10px;
        background:#ececec;
        font-size:18px;
        box-sizing:border-box;
    }

    textarea{
        resize:none;
    }

    .radio-group,
    .checkbox-group{
        margin-bottom:25px;
        font-size:18px;
    }

    .radio-group input,
    .checkbox-group input{
        margin-right:10px;
    }

    .btn{
        width:100%;
        padding:15px;
        background:darkmagenta;
        border:none;
        color:white;
        font-size:22px;
        border-radius:10px;
        cursor:pointer;
        transition:0.3s;
    }

    .btn:hover{
        background:#e60073;
    }

</style>

</head>
<body>

<div class="form-container">

    <h1>Student Profile Form</h1>

    <form method="POST" action="collectingFormProcess.php">

        <!-- NAME -->
        <label for="name">Student Name:</label>

        <input type="text" id="name" name="name" required>

        <!-- GENDER -->
        <div class="radio-group">

            <label>Gender:</label><br><br>

            <input type="radio" id="male" name="gender" value="Male" required>
            <label for="male">Male</label>

            <input type="radio" id="female" name="gender" value="Female">
            <label for="female">Female</label>

        </div>

        <!-- YEAR LEVEL -->
        <label for="yearLevel">Year Level:</label>

        <select name="yearLevel" id="yearLevel" required>

            <option value="">-- Select Year Level --</option>
            <option value="1st Year">1st Year</option>
            <option value="2nd Year">2nd Year</option>
            <option value="3rd Year">3rd Year</option>
            <option value="4th Year">4th Year</option>

        </select>

        <!-- PROGRAMMING SKILLS -->
        <div class="checkbox-group">

            <label>Programming Skills:</label><br><br>

            <input type="checkbox" name="skills[]" value="HTML">
            <label>HTML</label><br>

            <input type="checkbox" name="skills[]" value="CSS">
            <label>CSS</label><br>

            <input type="checkbox" name="skills[]" value="PHP">
            <label>PHP</label><br>

            <input type="checkbox" name="skills[]" value="JavaScript">
            <label>JavaScript</label>

        </div>

        <!-- COMMENTS -->
        <label for="comments">Comments:</label>

        <textarea name="comments" id="comments" rows="5" required></textarea>

        <button type="submit" class="btn">Submit</button>

    </form>

</div>

</body>
</html>