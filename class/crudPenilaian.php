<?php
include_once 'crud.php';
 
class crudPenilaian extends crud
{
    public function __construct()
    {
        parent::__construct();
    }
    
    public function getPenilaianNilai($alternatif=0, $kriteria=0)
    {      
		$query = "SELECT nilai_asli, nilai FROM saw_penilaian WHERE id_alternatif=$alternatif AND id_kriteria=$kriteria";
		$result = $this->getData($query);
		return $result;
    }

	public function getPenilaianByAlternatif($id_alternatif)
	{
		$sql = "SELECT * FROM saw_penilaian WHERE id_alternatif = '$id_alternatif'";
		$result = $this->getData($sql);
		return $result;
	}
	
    public function getKriteriaByAlternatif($id=0)
    {        
		$query = "SELECT
				k.id_kriteria, 
				k.nama_kriteria, 
				sw.nilai_asli, 
				sw.nilai 
				FROM saw_penilaian sw 
				JOIN saw_kriteria k ON sw.id_kriteria = k.id_kriteria
				WHERE sw.id_alternatif=$id";
		$result = $this->getData($query);
		return $result;
    }
	
    private function cekPenilaian($alternatif=0, $kriteria=0)
    {        
		$query = "SELECT count(id_penilaian) as jml FROM saw_penilaian WHERE id_alternatif=$alternatif AND id_kriteria=$kriteria";
		$result = $this->getData($query);
		return (int)$result[0]['jml'];
    }
	
    public function inputPenilaian($data = array()) 
	{
		if (count($data) < 4) {
			return false; // Pastikan data lengkap
		}
		
		$id_alternatif = $data[0];
		$id_kriteria = $data[1];
		$nilai_asli = $data[2];
		$nilai = $data[3];
		
		// Cek apakah data sudah ada
		$cek = $this->cekPenilaian($id_alternatif, $id_kriteria);
		
		if ($cek == 0) {
			// Insert data baru
			$sql = "INSERT INTO saw_penilaian(id_alternatif, id_kriteria, nilai_asli, nilai) 
					VALUES ('$id_alternatif', '$id_kriteria', '$nilai_asli', " . 
					($nilai !== null ? "'$nilai'" : "NULL") . ")";
		} else {
			// Update data yang sudah ada
			$sql = "UPDATE saw_penilaian SET 
					nilai_asli = '$nilai_asli', 
					nilai = " . ($nilai !== null ? "'$nilai'" : "NULL") . " 
					WHERE id_alternatif = '$id_alternatif' AND id_kriteria = '$id_kriteria'";
		}
		
		return $this->execute($sql);
	}

	public function getPenilaianByAlternatifKriteria($id_alternatif, $id_kriteria)
	{
		$sql = "SELECT * FROM saw_penilaian 
				WHERE id_alternatif = '$id_alternatif' AND id_kriteria = '$id_kriteria'";
		$result = $this->getData($sql);
		return $result;
	}

	public function updateNilaiDanAsli($id_alternatif, $id_kriteria, $nilai_asli, $nilai)
	{
		$id_alternatif = $this->escapeString($id_alternatif);
		$id_kriteria = $this->escapeString($id_kriteria);
		$nilai_asli = $this->escapeString($nilai_asli);
		$nilai = $this->escapeString($nilai);
		
		$sql = "UPDATE saw_penilaian SET 
				nilai_asli = '$nilai_asli',
				nilai = '$nilai'
				WHERE id_alternatif = '$id_alternatif' AND id_kriteria = '$id_kriteria'";
		
		$result = $this->execute($sql);
		
		if (!$result) {
			error_log("Error updateNilaiDanAsli: " . $this->getError());
		}
		
		return $result;
	}

	public function updatePenilaian($data, $id_penilaian)
	{
		if (count($data) < 4) {
			return false;
		}
		
		$id_alternatif = $data[0];
		$id_kriteria = $data[1];
		$nilai_asli = $data[2];
		$nilai = $data[3];
		
		$sql = "UPDATE saw_penilaian SET 
				id_alternatif = '$id_alternatif',
				id_kriteria = '$id_kriteria',
				nilai_asli = '$nilai_asli',
				nilai = " . ($nilai !== null ? "'$nilai'" : "NULL") . "
				WHERE id_penilaian = '$id_penilaian'";
		
		return $this->execute($sql);
	}

	public function deleteByAlternatif($id_alternatif)
	{
		$sql = "DELETE FROM saw_penilaian WHERE id_alternatif = '$id_alternatif'";
		return $this->execute($sql);
	}
	
    public function escapeString($value)
    {
        return $this->escape_string($value);
    } 

	// public function updateNilai($id_alternatif, $id_kriteria, $nilai)
	// {
	// 	$sql = "UPDATE saw_penilaian SET 
	// 			nilai = " . ($nilai !== null ? "'$nilai'" : "NULL") . "
	// 			WHERE id_alternatif = '$id_alternatif' AND id_kriteria = '$id_kriteria'";
		
	// 	return $this->execute($sql);
	// }
	
}

?>