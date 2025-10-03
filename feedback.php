<!DOCTYPE html>
<html>
<head>
    <title>Feedback Form - Local Sports Club</title>
    <style>
        h1 { color: blue; }
        p { font-family: Arial, sans-serif; }
    </style>
</head>
<body>
    <h1>Feedback Form</h1>

    <form method="post">
        Name: <input type="text" name="name"><br><br>
        Comment: <textarea name="comment"></textarea><br><br>
        <button type="submit">Send</button>
    </form>

    <hr>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $name = $_POST['name'];
        $comment = $_POST['comment'];

        echo "<h2>Feedback Received:</h2>";
        echo "<p><b>" . $name . "</b>: " . $comment . "</p>";
    }
    ?>
</body>
</html>
