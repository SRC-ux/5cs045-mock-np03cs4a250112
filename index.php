<?php
$servername = "localhost";
$username = "np03cs4a250112";
$password = "GSrXpgExznBzUW";
$dbname = "np03cs4a250112";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO exam_book (bookID, title, pages) VALUES (?, '?', ?)";

if($stmt = $conn->prepare($sql)) {
  // Bind parameters
  $stmt->bind_param("sss", $bookID, $title, $pages);

  $BookID = 3;
  $title = "Ranipokhari";
  $pages = 15;
  $stmt->execute();

  $BookID = 4;
  $title = "Nagpokhari";
  $pages = 18;
  $stmt->execute();
  echo "New records created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>MOck_exam</title>
</head>
<body>
	<h1>Exam books</h1>

<form action="/action_page.php">
  <label for="title">Title:</label><br>
  <input type="text" id="title" name="title"><br>
  <label for="title">Pages:</label><br>
  <input type="number" id="pages" name="pages"><br><br>
  <input type="submit" value="Submit">
</form> 

</body>
</html>