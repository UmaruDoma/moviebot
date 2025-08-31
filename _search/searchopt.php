<html>
<body>
<?php
function showList($name,$item,$table){
	echo '<form action="./_search/showMovies.php" method="post">';

	echo '<select name="'.$name.'">'; 
	echo '<OPTION VALUE=\'any\'>'.$name;

	$query = "SELECT `".$item."` FROM `".$table."` ORDER BY ".$item;
	$result = mysql_query($query) or die("Anfrage <br>".$query."<br>fehlgeschlagen: 2" . mysql_error());

	while ($row = mysql_fetch_array($result)) {
		echo '<option value=\''.$row[$item].'\'>'.$row[$item]."</option>\n";
	}
	echo '</select><input type="submit" /></form>';
	

}
	$link = mysql_connect("localhost","movierobot","movierobot") or die ("keine verbindung");
	mysql_select_db("movierobot") or die ("keine db");
?>

<table >
<tr>
<td>
<form action="./_search/showMovies.php" method="post"  target="view">
Name: <br><input type="text" name="fname" />
<input type="submit" />
</form>
</td>
<td>
 Stichwort :<?php	showList('keyword','keyword','keywords');?>
</td>
</tr>

<tr>
<td>
Genre :<?php	showList('genre','genre','genre');?>
</td>
<td>
Schauspieler : <?php	showList('actor','actor','actor');?>
</td>
</tr>

<tr>
<td>

</td>
<td>
	<form action="../_backend/process_folder.php" method="post" target="view">
	Neues Verzeichnis einlesen: <input type="text" name="neudir" />
	<input type="submit" />
	</form>

</td>
<td>
</td>
</tr>
</table>





<?php
	

	
	

	mysql_close($link);
	
	
?>






</body>
</html> 