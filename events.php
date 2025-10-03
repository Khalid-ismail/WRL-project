<?php
$conn = new mysqli("localhost","root","","sportsclub");
$result = $conn->query("SELECT * FROM events");

while($row = $result->fetch_assoc()){
  echo $row['name'] . " on " . $row['date'] . " at " . $row['location'] . "<br>";
}
?>
