<?php
// If the form was submitted, get the name from the form
if (isset($_POST['name'])) {
    $name = $_POST['name'];
} else {
    $name = "Guest"; // default if no name provided
}

// Display the welcome message
echo "Hello " . $name . ", welcome to the Sports Club!";
?>
