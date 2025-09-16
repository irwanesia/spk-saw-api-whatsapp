<?php
include_once 'crud.php';

class crudHasil extends crud
{
    public function __construct()
    {
        parent::__construct();
    }

    public function simpanRanking($data = array())
    {
        $sql = "INSERT INTO saw_hasil_ranking 
                (id_alternatif, nilai_V, ranking) 
                VALUES (
                    '{$data['id_alternatif']}',
                    '{$data['nilai_V']}', 
                    '{$data['ranking']}'
                )";
        
        return $this->execute($sql);
    }

    public function hapusRankingByID($id)
    {
        $sql = "DELETE FROM saw_hasil_ranking WHERE id_alternatif = '$id'";
        return $this->execute($sql);
    }

    public function getRankingByPeriode($id_periode)
    {
        $sql = "SELECT * FROM saw_hasil_ranking s
                JOIN saw_alternatif a ON s.id_alternatif=a.id_alternatif 
                WHERE a.id_periode = '$id_periode' 
                ORDER BY s.ranking ASC";
        return $this->getData($sql);
    }
}