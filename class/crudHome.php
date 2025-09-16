<?php
include_once 'crud.php';
 
class crudHome extends crud
{
    public function __construct()
    {
        parent::__construct();
    }
    
    public function jmlJml()
    {       
		$jml=array(); 
		
		$query = "SELECT COUNT(id_alternatif) as jml FROM saw_alternatif";
		$result = $this->getData($query);
		$jml['alternatif']=$result[0]['jml'];

		$query = "SELECT COUNT(a.id_penilaian) as jml FROM saw_penilaian a, saw_alternatif b, saw_kriteria c WHERE a.id_alternatif=b.id_alternatif AND a.id_kriteria=c.id_kriteria";
		$result = $this->getData($query);
		$jml['penilaian']=$result[0]['jml'];
		
		$query = "SELECT COUNT(id_periode) as jml FROM saw_periode";
		$result = $this->getData($query);
		$jml['periode']=$result[0]['jml'];
		
		$query = "SELECT COUNT(id_kriteria) as jml FROM saw_kriteria";
		$result = $this->getData($query);
		$jml['kriteria']=$result[0]['jml'];
		
		return $jml;
    }
			
}
?>