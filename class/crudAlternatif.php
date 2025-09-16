<?php
include_once 'crud.php';
 
class crudAlternatif extends crud
{
    public function __construct()
    {
        parent::__construct();
    }
    
    public function getAlternatif($periode=0)
    {        
		$query = "SELECT * FROM saw_alternatif WHERE id_periode=$periode ORDER BY id_alternatif ASC";
		$result = $this->getData($query);
		return $result;
    }

    public function getLastIDAlternatif()
    {        
      $query = "SELECT id_alternatif FROM saw_alternatif ORDER BY id_alternatif DESC LIMIT 1;";
      $result = $this->getData($query);
      return $result;
    }
	
    public function getAlternatifById($id=0)
    {        
		$query = "SELECT * FROM saw_alternatif WHERE id_alternatif=$id";
		$result = $this->getData($query);
		return $result;
    }
	
    public function cekAlternatif($where="")
    {        
      $q_add="";
      if ($where!="") { 
        $q_add = " WHERE ".$where;
      }
      $query = "SELECT * FROM saw_alternatif ".$q_add;
      $result = $this->getData($query);
      return $result;
    }
	
    public function inputAlternatif($data=array(), $stat, $id=0) 
    {
		$sql="";
		if($stat=="tambah") {
			$sql="INSERT INTO saw_alternatif(id_periode, nik, alternatif, no_whatsapp, alamat) VALUES ('$data[0]', '$data[1]', '$data[2]', '$data[3]', '$data[4]')";
		} else {
			$sql="UPDATE saw_alternatif SET id_periode='$data[0]', nik='$data[1]', alternatif='$data[2]', no_whatsapp='$data[3]', alamat='$data[4]' WHERE id_alternatif='$id'";
		}
		$result = $this->execute($sql);
        
        if ($result == false) {
            return false;
        } else {
            return true;
        }        
    }
	
    public function escapeString($value)
    {
        return $this->escape_string($value);
    }
}
?>