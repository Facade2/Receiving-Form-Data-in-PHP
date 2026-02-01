<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
<?php 
//Script3.3 handle_form.php / script 3.4 #2 / script 3.5 #3

ini_set ('display_errors',1); //let me learn from my mistakes!
error_reporting(E_ALL); //show all the possible probelms!


//this page recived the data ffrom feedback.html
// it will recive :title, name, email ,response, comments, and submit in $_POST

//create shorthand versions of the variables:

$title = $_POST ['title'];
$first_name = $_POST ['first_name'];
$last_name = $_POST ['last_name'];
$response = $_POST ['response'];
$comments = $_POST ['comments'];

//print the recived data:
print "<p> Thank you , $title $first_name $last_name, for your comments. </p>
<p> You stated that you found this to be '$response' and added:<br>$comments</p>";
?>	
</body>
</html>