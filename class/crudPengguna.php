<?php
include_once 'crud.php';
 
class crudPengguna extends crud
{
    public function __construct()
    {
        parent::__construct();
    }
    
    public function getPengguna()
    {        
		$query = "SELECT * FROM saw_pengguna ORDER BY id_pengguna ASC";
		$result = $this->getData($query);
		return $result;
    }
	
    public function getPenggunaById($id=0)
    {        
		$query = "SELECT * FROM saw_pengguna WHERE id_pengguna=$id";
		$result = $this->getData($query);
		return $result;
    }
	
    public function cekPengguna($where="")
    {        
		$q_add="";
		if ($where!="") { 
			$q_add = " WHERE ".$where;
		}
		$query = "SELECT * FROM saw_pengguna ".$q_add;
		$result = $this->getData($query);
		return $result;
    }
	
    public function inputPengguna($data=array(), $stat, $id=0) 
    {
		$sql="";
		if($stat=="tambah") {
			$sql="INSERT INTO saw_pengguna(nama, username, password, tipe) VALUES ('$data[0]', '$data[1]', '$data[2]', '$data[3]')";
		} else {
			if($data[4]=="") {
				$sql="UPDATE saw_pengguna SET nama='$data[0]', username='$data[1]', tipe='$data[3]' WHERE id_pengguna='$id'";
			} else {
				$sql="UPDATE saw_pengguna SET nama='$data[0]', username='$data[1]', password='$data[2]', tipe='$data[3]' WHERE id_pengguna='$id'";
			}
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