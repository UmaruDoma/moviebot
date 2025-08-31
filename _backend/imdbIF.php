<?php
	include_once(__DIR__ .'\imdbphp2-2.2.2\imdb.class.php');
	require_once("imdbsearch.class.php"); 
	$search = new imdbsearch();     // eine Instanz der Such-Klasse erstellen. Für Moviepilot: $search = new pilotsearch();
?>