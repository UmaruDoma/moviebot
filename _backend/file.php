<?php

class mFile extends persistable{


	private $basename;
	private $path;
	private $extension;
	private $isDVD;
	private $IFIMDB; 
	private $hdIdx;
	private $fileidx;


	public function __construct ($basename,$path,$extension,$isDVD,$hdIdx)
	{
		$this->basename 	= $basename;
		$this->path 		= $path;
		$this->extension 	= $extension;
		$this->isDVD 		= $isDVD;
		$this->hdIdx		= $hdIdx;
		// create imdb object 
		$IFIMDB = "nix";
		$this->writeFile2DB();
	}
	public function setBasename ($basename)
	{
		$this->basename = basename;
	}
	public function getBasename ()
	{
		return $this->basename;
	}
	public function getExtension ()
	{
		return $this->extension;
	}
	public function setExtension ($ext)
	{
		$this->extension = $ext;
	}
	public function setisDVD ($in)
	{
		$this->isDVD = $in;
	}
	public function getisDVD ()
	{
		return $this->isDVD;
	}
	public function setmID ($in)
	{
		$this->mID = $in;
	}
	public function getmID ()
	{
		return $this->mID;
	}
	public function setPath ($in)
	{
		$this->path = $in;
	}
	public function getPath ()
	{
		return $this->path;
	}
	
	// ---------------------------------------------
	// schreibt dateiinfo in db
	// ---------------------------------------------
	private function writeFile2DB ()
	{
		list($driveletter, $pathslash)  = explode (':',$this->path);

		$patharr = explode ('\\',$pathslash);
		$path= implode ('|',$patharr);
		

		$query = 'SELECT fileidx FROM file WHERE  path=\''.$path.'\'  AND filename = \''.$this->basename.'\'';
		$result = mysql_query($query,persistable::$link) or die("Anfrage <br>".$query."<br>fehlgeschlagen: 2" . mysql_error());

		if ($row = mysql_fetch_array($result, MYSQL_ASSOC)) {
			$fileidx = $row["fileidx"];
			echo " :-)already processed !<br>";
		}
		else{

			$query ='INSERT INTO file(harddiskidx, path, filename, imdbkey) VALUES (\''.$this->hdIdx.'\',\''.$path.'\',\''.$this->basename.'\',\''.$this->IFIMDB.'\')';
			$result = mysql_query($query,persistable::$link) or die("Anfrage <br>".$query."<br>fehlgeschlagen: 2" . mysql_error());
			$query = 'SELECT fileidx FROM file WHERE  path=\''.$path.'\'  AND filename = \''.$this->basename.'\'';
			$result = mysql_query($query,persistable::$link) or die("Anfrage <br>".$query."<br>fehlgeschlagen: 2" . mysql_error());
			$row = mysql_fetch_array($result, MYSQL_ASSOC);
			$this->fileidx = $row["fileidx"];

		}
	}
	
}

?>