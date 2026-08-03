<?php
if (isset($_POST['submit'])) {
    echo "Username: " . $_POST['uname'] . "<br>";

    echo "Email: " . $_POST['email'] . "<br>";

    echo "Password: " . $_POST['password'] . "<br>";

    echo "gender: " . $_POST['gender'] . "<br>";

    $hobbies = $_POST['hobby'];
    echo "Hobby: ";
    foreach ($hobbies as $h) {
        echo $h . ",";
    }
    echo "<br>";

    echo "Age: " . $_POST['age'] . "<br>";
}
