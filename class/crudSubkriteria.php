<?php
include_once 'crud.php';

class crudSubkriteria extends crud
{
  public function __construct()
  {
    parent::__construct();
  }

  public function getSubkriteria()
  {
    $query = "SELECT * FROM saw_subkriteria ORDER BY id ASC";
    $result = $this->getData($query);
    return $result;
  }

  public function getSubkriteriaById($id = 0)
  {
    $query = "SELECT * FROM saw_subkriteria WHERE id=$id";
    $result = $this->getData($query);
    return $result;
  } 

  public function getSubkriteriaByIdNilai($id_kriteria, $nilai)
  {
    $query = "SELECT * FROM saw_subkriteria WHERE id_kriteria=$id_kriteria AND nilai=$nilai";
    $result = $this->getData($query);
    return $result;
  } 

  public function getSubkriteriaByIdKriteria($id = 0)
  {
    $query = "SELECT * FROM saw_subkriteria WHERE id_kriteria=$id";
    $result = $this->getData($query);
    return $result;
  } 

  public function cekSubkriteria($where = "")
  {
    if ($where != "") {
      $q_add = " WHERE " . $where;
    }
    $query = "SELECT * FROM saw_subkriteria " . $q_add;
    $result = $this->getData($query);
    return $result;
  }

  public function inputSubkriteria($data = array(), $stat, $id = 0)
  {
    $sql = "";
    if ($stat == "tambah") {
      $sql = "INSERT INTO saw_subkriteria(id_kriteria, nama_subkriteria, nilai) VALUES ('$data[0]','$data[1]','$data[2]')";
    } else {
      $sql = "UPDATE saw_subkriteria SET id_kriteria='$data[0]', nama_subkriteria='$data[1]', nilai='$data[2]'WHERE id='$id'";
    }
    $result = $this->execute($sql);

    if ($result == false) {
      echo 'Error: cannot execute the command';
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
