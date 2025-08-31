<?php
include_once 'persistable.php';
class harddisk extends persistable
{
	private $drivename;
	private $serialnumber;
	private $hdidx;
	
	public function gethdidx ()
	{
		return $this->hdidx;
	}
	
	public function getdrivename ()
	{
		return $this->drivename;
	}
	public function getserialnumber ()
	{
		return $this->serialnumber;
	}

	public function __construct ($path)
	{
		list($driveletter, $pathslash)  = explode (':',$path);

		list ($this->drivename, $this->serialnumber) = $this->read_drive_param($driveletter);
		
		$this->writehd();

	}
	
	// ---------------------------------------------
	// schreibt harddisk info in db
	// ---------------------------------------------
	private function writehd ()
	{

		echo "<br>-----writehd ($this->drivename, $this->serialnumber) -----------------------------------------<br>";

		//$this->drivename, $this->serialnumber
		$query = 'SELECT harddiskidx FROM harddisk where harddiskid=\''. $this->serialnumber .'\' and name=\''.$this->drivename.'\'';
		$result = mysql_query($query,persistable::$link) or die("Anfrage <br>".$query."<br>fehlgeschlagen: 2" . mysql_error());
		
		if ($row = mysql_fetch_array($result, MYSQL_ASSOC)) {
			//printf("ID: %s", $row["harddiskidx"]);
			$this->hdidx = $row["harddiskidx"];
		}
		else {
			$query = 'INSERT INTO harddisk( harddiskid, name) VALUES (\''.$this->serialnumber.'\',\''.$this->drivename.'\')';
			$result = mysql_query($query,persistable::$link) or die("Anfrage <br>".$query."<br>fehlgeschlagen: 2" . mysql_error());
			$query = 'SELECT harddiskidx FROM harddisk where harddiskid=\''. $this->serialnumber .'\' and name=\''.$this->drivename.'\'';
			$result = mysql_query($query,persistable::$link) or die("Anfrage <br>".$query."<br>fehlgeschlagen: 2" . mysql_error());
			$row = mysql_fetch_array($result, MYSQL_ASSOC);
			$this->hdidx = $row["harddiskidx"];
		}
	}

	// ---------------------------------------------
	// Kennung der Harddisk auslesen,
	// name der platte und seriennummer von dir
	// ---------------------------------------------
	private function read_drive_param ($drive_letter){
	//	echo __DIR__ ."<BR>";

		$hdidcmd = shell_exec(__DIR__ . '\gethdid.bat '.$drive_letter) or die ("no exec");
	//	echo $hdidcmd.'<br>';
		$hderg = str_word_count($hdidcmd, 1, '/\‰ˆ¸‰‹÷ƒ-0123456789_:');
		//echo $hderg; ist ein array
		$hdergcount = str_word_count($hdidcmd);
	//	echo $hdergcount.'<br>';

		//echo $hdidcmd;
		$not_finished = true;
		$state = 'Laufwerk';
		$i= 0;
		do {
		//	echo $hderg[$i].'<br>';
			// suche nach Laufwerk
			if ($state == 'Laufwerk'){
				if ($hderg[$i] == 'Laufwerk'){
					$i+= 3; // drei weiter stehts
					$lwname = $hderg[$i];
					$state = 'Volumeseriennummer';
				}
			}
			// Suche nach Volumeseriennummer
			if ($state == 'Volumeseriennummer')
					if ($hderg[$i] == 'Volumeseriennummer:'){
					$i++; // eins weiter stehts
					$volserial = $hderg[$i];
					$not_finished = false;
				}


			$i++;

		} while ($not_finished && ($i < $hdergcount));
		return array($lwname,$volserial);
	}

}


?>