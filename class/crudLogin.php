<?php
include_once 'crud.php';
 
class crudLogin extends crud
{
    public function __construct()
    {
        parent::__construct();
    }
    
    public function getLogin($username, $password)
    {        
		$query = "SELECT * FROM saw_pengguna WHERE username='".$username."' AND password='".$password."'";
		$result = $this->getData($query);
		return $result;
    }
	
	public function getUser($id, $tipe)
    {        
		$query = "SELECT * FROM saw_pengguna WHERE id_pengguna='".$id."'";
		$result = $this->getData($query);
		return $result;
    }

	public function inputPassword($pass, $id)
    {        
		$query = "UPDATE saw_pengguna SET password='".$pass."' WHERE id_pengguna='".$id."'";
		$result = $this->execute($query);
        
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