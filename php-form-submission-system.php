<?php
$insert = false;       // default: form abhi submit nahi hua

if (isset($_POST['name'])) { 
    $server   = "localhost";
    $username = "root";
    $password = "";
    $database = "trip";          // <--- apna DB name

    // DB se connect
    $con = mysqli_connect($server, $username, $password, $database);

    if (!$con) {
        die("Connection failed due to " . mysqli_connect_error());
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name   = $_POST['name'];
        $age    = $_POST['age'];
        $gender = $_POST['gender']; 
        $email  = $_POST['email'];
        $phone  = $_POST['phone'];
        $desc   = $_POST['desc'];

        $sql = "INSERT INTO `trip` (`name`, `age`, `gender`, `email`, `phone`, `other`, `dt`) 
                VALUES ('$name', '$age', '$gender', '$email', '$phone', '$desc', current_timestamp())";

        if ($con->query($sql) === true) {
            $insert = true;       // success -> message dikhayenge
        } else {
            $error = "ERROR: $sql <br> " . $con->error;
        }

        $con->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>welcome to travel form</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Playwrite+US+Trad+Guides&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <img class="bg" src="bg.jpg" alt="IIT kharagpur">
    <div class="container">
        <h1>welcome to IIT kharagpur us trip form</h1>
        <p>enter your detail and submit this form to confirm your participation in the trip</p>

        <?php if ($insert): ?>
            <p class="submitmsg">thanks for submitting your form. we are happy to see you joining us for the US trip</p>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="index.php" method="post">
            <input type="text"   name="name"   id="name"   placeholder="Enter your name">
            <input type="number" name="age"    id="age"    placeholder="Enter your age">
            <input type="text"   name="gender" id="gender" placeholder="Enter your gender">
            <input type="email"  name="email"  id="email"  placeholder="Enter your email">
            <input type="phone"  name="phone"  id="phone"  placeholder="Enter your phone">
            <textarea name="desc" id="desc" rows="10" cols="30" placeholder="Enter any other information here"></textarea>
            <button class="btn" type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
