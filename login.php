<?php

        $username =     $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];

    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            display: flex;
            justify-content: center;
            flex-direction: column;
            
        }
        .text{
            border: 1px solid #ccc;
            padding: 20px 30px;
            max-width: 400px;
            margin: auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            display: flex;
            justify-content: center;
            flex-direction: column;
        }
        h2{
            color: #333;
            font-size: 40px;
        }
        p{
            font-size: 20px;
            color: #555;
        }
        span{
            font-weight: bold;
            color: #000;
            padding: 10px;
            margin-top: 10px;   
        }
        a{
            text-decoration: none;
            color: white;
            background-color: #007BFF;
            padding: 10px 15px;
            border-radius: 8px;
            transition: all 0.4s ease;
            width: fit-content;
            margin-top: 10px;
        }
        a:hover{
            background-color: #0056b3;
        }
    </style>
<body>
    <div class="text">
<h2>Login Details</h2>
<p>Please check the details you submitted:</p>
<p>Username:<span> <?php echo  $username?> </span></p>
<p>Email: <span> <?php echo  $email?></span></p>
<p>Password:<span> <?php echo  $password?></span></p>
<p><a href="./question2.html">Go back to the form</a></p>
</div>
</body>
</html>