<?php
include_once 'crud.php';

class crudPeriode extends crud
{
  public function __construct()
  {
    parent::__construct();
  }

  public function getPeriode()
  {
    $query = "SELECT * FROM saw_periode ORDER BY id_periode DESC";
    $result = $this->getData($query);
    return $result;
  }

  public function getPeriodeTerbaru()
  {
    $query = "SELECT * FROM saw_periode ORDER BY id_periode DESC LIMIT 0, 1";
    $result = $this->getData($query);
    return @$result[0];
  }

  public function getPeriodeById($id = 0)
  {
    $query = "SELECT * FROM saw_periode WHERE id_periode=$id";
    $result = $this->getData($query);
    return $result;
  }

  public function cekPeriode($where = "")
  {
    if ($where != "") {
      $q_add = " WHERE " . $where;
    }
    $query = "SELECT * FROM saw_periode " . $q_add;
    $result = $this->getData($query);
    return $result;
  }

  public function inputPeriode($data = array(), $stat, $id = 0)
  {
    $sql = "";
    if ($stat == "tambah") {
      $sql = "INSERT INTO saw_periode(nama_periode) VALUES ('$data[0]')";
    } else {
      $sql = "UPDATE saw_periode SET nama_periode='$data[0]' WHERE id_periode='$id'";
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
