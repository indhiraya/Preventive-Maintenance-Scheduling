<?php

namespace App\Imports;

use App\Models\HistoryMaintenance;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class HistoryMaintenanceImport implements 
    ToModel, 
    WithHeadingRow, 
    WithChunkReading,
    WithBatchInserts
{
    public function model(array $row)
    {
        if (empty($row['equip_no']) || empty($row['work_order'])) {
            return null;
        }

        return new HistoryMaintenance([
            'DSTRCT_CODE'   => $row['dstrct_code'] ?? null,
            'WORK_ORDER'    => $row['work_order'] ?? null,
            'WO_DESC'       => $row['wo_desc'] ?? null,
            'STD_JOB_NO'    => $row['std_job_no'] ?? null,
            'SJ_DSTRCT_CODE'=> $row['sj_dstrct_code'] ?? null,
            'WO_TYPE'       => $row['wo_type'] ?? null,
            'MAINT_TYPE'    => $row['maint_type'] ?? null,
            'ORIG_PRIORITY' => $row['orig_priority'] ?? null,
            'ORIGINATOR_ID' => $row['originator_id'] ?? null,
            'WO_STATUS_M'   => $row['wo_status_m'] ?? null,
            'WO_STATUS_U'   => $row['wo_status_u'] ?? null,

            'RAISED_DATE'   => $this->transformDate($row['raised_date'] ?? null),
            'REQ_BY_DATE'   => $this->transformDate($row['req_by_date'] ?? null),
            'PLAN_FIN_DATE' => $this->transformDate($row['plan_fin_date'] ?? null),
            'CLOSED_DT'     => $this->transformDate($row['closed_dt'] ?? null),

            'BULAN'         => $row['bulan'] ?? null,
            'BULAN_TEXT'    => $row['bulan_text'] ?? null,
            'COMPLETED_BY'  => $row['completed_by'] ?? null,
            'PARENT_WO'     => $row['parent_wo'] ?? null,
            'WORK_GROUP'    => $row['work_group'] ?? null,
            'ASSIGN_PERSON' => $row['assign_person'] ?? null,
            'PLAN_PRIORITY' => $row['plan_priority'] ?? null,
            'EQUIP_NO'      => $row['equip_no'] ?? null,
            'TAHUN'         => $row['tahun'] ?? null,
            'BULAN2'        => $row['bulan2'] ?? null,
            'ACCOUNT_CODE'  => $row['account_code'] ?? null,
            'FUNGSI'        => $row['fungsi'] ?? null,
        ]);
    }

    private function transformDate($value)
    {
        if (empty($value) || $value == '-') return null;

        try {
            if ($value instanceof \DateTime) {
                return Carbon::instance($value)->format('Y-m-d');
            }

            if (is_numeric($value)) {
                return Carbon::instance(
                    Date::excelToDateTimeObject($value)
                )->format('Y-m-d');
            }

            return Carbon::parse($value)->format('Y-m-d');

        } catch (\Exception $e) {
            return null;
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function batchSize(): int
    {
        return 1000;
    }
}