<?php

include_once 'iterateFolder.php';
include_once 'harddisk.php';
include_once 'file.php';

$neuesdir = $_POST["neudir"];
$iterator = new IterateFolder($neuesdir);
persistable::openDatabase();
try {
		// get hd info
		$hd = new harddisk($neuesdir);
		echo "HD_Serial ".$hd->getserialnumber()." ".$hd->getdrivename()." # ".$hd->gethdidx()."<BR>";
		while ($iterator->next())
		{
			// get file info 
			$basename = $iterator->getCurBasename();
			echo "PROCESS ".$basename."<BR>";
			$path = $iterator->getCurPath();
			echo "--path ".$path."<BR>";
			$ext = $iterator->getCurExtension();
			echo "--ext ".$ext."<BR>";
			$isDVD = $iterator->isCurDVDFolder()?"TRUE":"FALSE";
			echo "--isDVD ".$isDVD."<BR>";
			$file = new mFile($basename,$path,$ext,$isDVD,$hd->gethdidx());

			// see if file is already processed
			
			// strip filename
			// find imdb movie
			// ok save attributes and pict
			// no save attributes and create pict
		}
		$iterator->dumpStack();

		
}
catch (Exception $e) {
    echo 'Exception abgefangen: ',  $e->getMessage(), "\n";
	$iterator->dumpStack();

}
persistable::closeDatabase();
?>