<?php

require __DIR__ . '/connect.php';

$stmt->bind_param("sss", $Title, $Rating, $Genre);



?>

<!DOCTYPE html>
<html>
<head>
<title>Movie exam</title>
</head>
<body>

<form>
  <label for="Tname">Title:</label><br>
  <input type="text" id="Tname" name="Tname"><br>
  <label for= "rate"> rating </label>
  <select name= "rate" id ="rate">
     <option value="1">1</option>
      <option value="2">2</option>
       <option value="3">3</option>
      <option value="4">4</option>
      <option value="5">5</option>
  </select><br>

   <label for="Gname">Genre:</label><br>
  <input type="text" id="Gname" name="Gname"><br>
  <label for="dname">description:</label><br>
  <input type="text" id="dname" name="dname">
</form>

</body>
</html>

