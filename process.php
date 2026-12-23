<!DOCTYPE html>
<html>
<head>
    <title>Registration Details</title>
</head>

<body>

    <h1>Registration Details</h1>

    <?php

    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $phone = $_POST["phone"] ?? "";
    $gender = $_POST["gender"] ?? "Not selected";
    $course = $_POST["course"] ?? "";
    $address = $_POST["address"] ?? "";

    $hobbies = isset($_POST["hobbies"])
        ? implode(", ", $_POST["hobbies"])
        : "None";

    echo "<p><b>Name:</b> " . htmlspecialchars($name) . "</p>";
    echo "<p><b>Email:</b> " . htmlspecialchars($email) . "</p>";
    echo "<p><b>Phone:</b> " . htmlspecialchars($phone) . "</p>";
    echo "<p><b>Gender:</b> " . htmlspecialchars($gender) . "</p>";
    echo "<p><b>Course:</b> " . htmlspecialchars($course) . "</p>";
    echo "<p><b>Hobbies:</b> " . htmlspecialchars($hobbies) . "</p>";
    echo "<p><b>Address:</b> " . htmlspecialchars($address) . "</p>";

    ?>

</body>
</html>