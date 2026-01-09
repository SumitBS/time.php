<?php
header("refresh:1");
date_default_timezone_set("asia/kolkata");
?>

<!doctype html>
<html>
<head>
<title> running clock </title>

</head>
<body>
<span>
<h3>  CURRENT TIME:</h3>
</span>
<div>
<?php
echo date("h:i:s A");
?>
<div>
</body>
</html>