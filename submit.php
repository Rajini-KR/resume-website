<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Submission Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Submitted Information</h2>

    <?php
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $fullname = htmlspecialchars($_POST["fullname"]);
            $email    = htmlspecialchars($_POST["email"]);
            $phone    = htmlspecialchars($_POST["phone"]);
            $dob      = htmlspecialchars($_POST["dob"]);
            $gender   = htmlspecialchars($_POST["gender"]);

            echo "<p><strong>Name:</strong> $fullname</p>";
            echo "<p><strong>Email:</strong> $email</p>";
            echo "<p><strong>Phone:</strong> $phone</p>";
            echo "<p><strong>Date of Birth:</strong> $dob</p>";
            echo "<p><strong>Gender:</strong> $gender</p>";
        }
    ?>

</div>

</body>
</html>
