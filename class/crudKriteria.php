<?php
include_once 'crud.php';

class crudKriteria extends crud
{
  public function __construct()
  {
    parent::__construct();
  }

  public function getKriteria()
  {
    $query = "SELECT * FROM saw_kriteria ORDER BY id_kriteria ASC";
    $result = $this->getData($query);
    return $result;
  }

  public function getSubkriteriaByIdKriteria($id)
  {
    $query = "SELECT * FROM saw_subkriteria WHERE id_kriteria = '$id'";
    $result = $this->getData($query);
    return $result;
  }

  public function getKriteriaById($id = 0)
  {
    $query = "SELECT * FROM saw_kriteria WHERE id_kriteria=$id";
    $result = $this->getData($query);
    return $result;
  }

  public function cekKriteria($where = "")
  {
    if ($where != "") {
      $q_add = " WHERE " . $where;
    }
    $query = "SELECT * FROM saw_kriteria " . $q_add;
    $result = $this->getData($query);
    return $result;
  }

  public function inputKriteria($data = array(), $stat, $id = 0)
  {
    $sql = "";
    if ($stat == "tambah") {
      $sql = "INSERT INTO saw_kriteria(kode, nama_kriteria, nilai_atribut, bobot) VALUES ('$data[0]','$data[1]','$data[2]','$data[3]')";
    } else {
      $sql = "UPDATE saw_kriteria SET kode='$data[0]', nama_kriteria='$data[1]',nilai_atribut='$data[2]',bobot='$data[3]' WHERE id_kriteria='$id'";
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
