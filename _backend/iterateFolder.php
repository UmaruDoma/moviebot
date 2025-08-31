
<?php
// ---------------------------------------------
// durchlaeft den Dateibaum 
//----------------------------------------------

include_once 'stack.php';
include_once 'strutil.php';

class IterateFolder
{
 private $iter;
 private $dirStack;
 private $CurIsDVDFolder;
 private $IsFirst;
 
 private function initIterator ($pathname)
 {
	$this->IsFirst = true;
	$this->iter = new DirectoryIterator($pathname);// as $fileInfo;

 }
 
 public function __construct ($path)
 {
	$this->initIterator ($path);
	$this->dirStack = new PStack(10000);
	$this->CurIsDVDFolder = false;
 }

 public function getCurPath()
 {
	return $this->iter->getPath();
 }
 public function getCurExtension()
 {
	return $this->iter->getExtension();
 }
 public function getCurBasename()
 {
	return $this->iter->getBasename();
 }
 public function isCurDVDFolder()
 {
	return $this->CurIsDVDFolder;
 }
 public function getCurPathname()
 {
	return $this->iter->getPathname();
 }
 


 
 private function IsDVDfolder()
 {
	$temp = new DirectoryIterator($this->iter->getPathname());
	foreach ($temp as $fileinfo) 
	{
		if (!strcasecmp ( $fileinfo->getFilename() , "VIDEO_TS" )) 
		{ 
			$this->CurIsDVDFolder = true;
			return true;
		}
	}
	$this->CurIsDVDFolder = false;
	return false;
}
private function IsValidExtension()
{
	$extension = $this->iter->getExtension();
	if ( !strcasecmp ( $extension ,'mov')) return true;
	if ( !strcasecmp ( $extension ,'avi')) return true;
	if ( !strcasecmp ( $extension ,'mp4')) return true;
	if ( !strcasecmp ( $extension ,'mpeg')) return true;
	if ( !strcasecmp ( $extension ,'mpg')) return true;
	if ( !strcasecmp ( $extension ,'qt')) return true;
	if ( !strcasecmp ( $extension ,'wmv')) return true;
	if ( !strcasecmp ( $extension ,'flv')) return true;
	if ( !strcasecmp ( $extension ,'asf')) return true;
	if ( !strcasecmp ( $extension ,'divx')) return true;
	if ( !strcasecmp ( $extension ,'xvid')) return true;
	if ( !strcasecmp ( $extension ,'3gp')) return true;
	if ( !strcasecmp ( $extension ,'mp4')) return true;
	if ( !strcasecmp ( $extension ,'mkv')) return true;
	if ( !strcasecmp ( $extension ,'mka')) return true;
	if ( !strcasecmp ( $extension ,'mks')) return true;

	return false;
}


 private function validnext()
 {
//	DBG ("validnext >>>>>>>>>>>>>>>>>>>>>");
	$this->iter->next();
//	DBGO ("validnext",$this->iter->getFilename());
	
	$this->CurIsDVDFolder = false;
	if ($this->iter->valid()){ 
//		DBG ("true ......................");
		return true;
	}
	else
	{// see if there is something on the stack
//		DBG ("false !!!");
		while (true){
			if (!$this->dirStack->isEmpty())
			{			
				$pathname = $this->dirStack->pop();
				$this->initIterator ($pathname);
				
//				DBG ("SUBDIR +++");
//				DBGO ("validnext2",$pathname);
				if ($this->iter->valid()) 
				{// now examine this subdir 	
//					DBGO ("validnext2",$this->iter->getFilename());
					return true;
				}	
			}
			else 
			{ // nothing more on the stack
				return false;
			}
		}
	}
 }
 private function getItem()
{
	$foundValidFile = false;
	while (!$foundValidFile){
	try{
		DBG("-----------------------------------------");
//		$file = $this->iter->current();
//		DBGO ("name",$file->getFilename());
		while ($this->iter->isDot()){// leave out dot and dotdot
			if (!$this->validnext())throw new RunTimeException('Listoff');
//			$file = $this->iter->current();
		}
		while ($this->iter->isDir() And !$this->CurIsDVDFolder){
			if (!$this->IsDVDfolder()and !$this->iter->isDot())
				{// store subfolder for later examination
				 // if its not a dvd subfolder
					DBGO("TRACE PUSH",$this->iter->getPathname());
					$this->dirStack->push($this->iter->getPathname());
					if (!$this->validnext())throw new RunTimeException('Listoff');
				}
			else{// process the name of the folder 
				$this->CurIsDVDFolder = true;
			}			
//			$file = $this->iter->current();
		}
		if (!$this->CurIsDVDFolder)
		{//proper file extension ?
			if ($this->IsValidExtension())
			{// ok take it for examination
				$foundValidFile = true; // obsolete
				return true;
			}
			else{// dont take it, its not a movie, see whats next
				$foundValidFile = false; // obsolete
				if (!$this->validnext())throw new RunTimeException('Listoff');				
			}
		}
		else {// dvd folder
			$foundValidFile = true; 
			return true;
		}
	
	}
	catch(Exception $e)
	{
		echo 'Exception abgefangen:return false ',  $e->getMessage(), "\n";
		return false; // nothing more in stack
	}
	}//while !$foundValidFile
}
 
public function next()
{
	try{
		if ($this->IsFirst)
		{// get first
			if ($this->iter->valid())
			{
				$this->IsFirst = false;
				return $this->getItem();
			}	
			else if ($this->validnext()) return $this->getItem();
				 else return false;
					

		}
		else   
		{// get next
			if ($this->validnext()) return $this->getItem();
			else return false;
		}
	}
	catch (Exception $e)
	{
		echo 'Exception abgefangen: ',  $e->getMessage(), "\n";	
	}
}
 
public function dumpStack ()
{
	try {
		while (!$this->dirStack->isEmpty()){
			$file = $this->dirStack->pop();
			echo "DirStack   ".$file."<BR>";
		}
	}
	catch (Exception $e)
	{
		echo 'Exception abgefangen: ',  $e->getMessage(), "\n";	
	}
	
} 
 

}
?>
