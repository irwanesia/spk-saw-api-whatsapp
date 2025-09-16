<?php
include_once 'crud.php';
 
class mSAW extends crud
{
    public function __construct()
    {
        parent::__construct();
    }
	
	public function SAW($kriteria=[], $alternatif=[], $nilai=[]){
		// Validasi input
		if (empty($kriteria) || empty($alternatif) || empty($nilai)) {
			return [];
		}

		$_pembagi=[];
		foreach($kriteria as $id_krit => $data_kriteria){
			$_arr=[];
			foreach($alternatif as $id => $data){
				// Pastikan nilai adalah angka, bukan array
				$nilai_item = $nilai[$id][$id_krit];
				if (is_array($nilai_item)) {
					// Jika masih array, ambil nilai pertama atau default
					$nilai_item = $nilai_item[0]['nilai'] ?? 0;
				}
				$_arr[] = $nilai_item;
			}
			$_pembagi[$id_krit]=($data_kriteria['tipe']=="Keuntungan") ? max($_arr) : min($_arr);
		}

		//Normalisasi
		//=============================================================
		$nilai_normal = [];
		foreach ($alternatif as $id => $data) {
			foreach ($kriteria as $id_krit => $data_kriteria) {
				if ($_pembagi[$id_krit] == 0) {
					// Handle division by zero - set to 0 or appropriate default value
					$nilai_normal[$id][$id_krit] = 0;
					// Alternatively, you could log this error or throw an exception
					// error_log("Division by zero for kriteria: " . $id_krit);
					continue;
				}
				
				if ($data_kriteria['tipe'] == "Keuntungan") {
					$nilai_normal[$id][$id_krit] = $nilai[$id][$id_krit] / $_pembagi[$id_krit];
				} elseif ($data_kriteria['tipe'] == "Biaya") {
					// Also check if nilai is 0 to avoid division by zero
					if ($nilai[$id][$id_krit] == 0) {
						$nilai_normal[$id][$id_krit] = 0;
					} else {
						$nilai_normal[$id][$id_krit] = $_pembagi[$id_krit] / $nilai[$id][$id_krit];
					}
				}
			}
		}

		//Hitung Nilai V (Nilai Preferensi)
		//=============================================================
		$nilai_v=[];
		$nilai_normal_terbobot=[];
		foreach($alternatif as $id => $data){
			$_nilai_v=0;
			foreach($kriteria as $id_krit => $data_kriteria){
				$nilai_terbobot=$nilai_normal[$id][$id_krit] * $data_kriteria['bobot'];
				$nilai_normal_terbobot[$id][$id_krit]=$nilai_terbobot;
				$_nilai_v+=$nilai_terbobot;
			}
			$nilai_v[$id]=$_nilai_v;
		}
					
		$hasil=[];
		$hasil['nilai_Normal']=$nilai_normal;
		$hasil['nilai_Normal_Terbobot']=$nilai_normal_terbobot;
		$hasil['nilai_V']=$nilai_v;
		return($hasil);
	}
	
    public function escapeString($value)
    {
        return $this->escape_string($value);
    }
}
?>