<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\Documents;

class HomeModel extends Model
{
    public function summary(): array
    {
        $queries = [];
        foreach (Documents::TYPES as $type => [, $table, $column]) {
            $queries[] = "SELECT '$type' AS kind, $column AS division_id, COUNT(*) AS total,
                SUM(CASE WHEN dokumen <> '' THEN 1 ELSE 0 END) AS uploaded
                FROM $table GROUP BY $column";
        }
        $result = ['tot_surat' => 0, 'surat_up' => 0];
        foreach (Documents::IDS as $division => $id) {
            $result['smp_' . $division] = $result['upl_' . $division] = array_fill_keys(array_keys(Documents::TYPES), 0);
        }
        $divisions = array_flip(Documents::IDS);
        foreach ($this->db->query(implode(' UNION ALL ', $queries))->getResultArray() as $row) {
            $result['tot_surat'] += $row['total'];
            $result['surat_up'] += $row['uploaded'];
            $division = $divisions[$row['division_id']] ?? null;
            if ($division !== null) {
                $result['smp_' . $division][$row['kind']] = (int) $row['total'];
                $result['upl_' . $division][$row['kind']] = (int) $row['uploaded'];
            }
        }
        return $result;
    }
    public function totalDataTabel($table)
    {
        return $this->db->table($table)->countAll();
    }
    public function TotalUsers()
    {
        return $this->db->table('users')->where('deleted_at', NULL)->countAllResults();
    }
    public function fileUp($table)
    {
        return $this->db->table($table)->where('dokumen !=', '')->countAllResults();
    }
}
