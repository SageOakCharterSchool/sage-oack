<?php

namespace App\Jobs;

use App\Models\TablesMapping;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Jobs\UploadRecordsIntoMultiTable;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ProcessUploadedFileInChunks implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $dataCSV,$cycleId, $tableId,$i,$from,$to,$fieldsForThisTable,$userId;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($dataCSV,$cycleId, $tableId,$i,$from,$to,$fieldsForThisTable,$userId)
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        $this->i = $i;
        $this->from = $from;
        $this->to = $to;
        $this->cycleId = $cycleId;
        $this->tableId = $tableId;
        $this->dataCSV = $dataCSV;
        $this->fieldsForThisTable = $fieldsForThisTable;
        $this->userId = $userId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $rowNumber = $this->from + 1;
        for ($j = $this->from;$j<=$this->to;$j++) {
            $data = $this->dataCSV[$j] ?? [];
            //Log::info([$j,$this->from,$this->to,$data]);
            foreach ($data as $k => $field) {
                $field = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $field);
                $field = preg_replace('/\s+/S', " ", $field);
                $field = str_replace(array("\r\n", "\r", "\n", "\t"), ' ', $field);
                $field = trim(preg_replace("/(\s*[\r\n]+\s*|\s+)/", ' ', $field));
                $data[$k] = $field;
            }
            $dataFinal[] = $data;
            //dd($dataFinal,$fieldsForThisTable['fields']);
            foreach ($this->fieldsForThisTable['fields'] as $field) {
                //dd($field,$fieldsForThisTable['isStudent']);
                $tmpData = [
                    'teacher_id' => null,
                    'student_id' => $data[$this->fieldsForThisTable['isStudent']] ?? 0,
                    'cycle_id' => $this->cycleId,
                    'table_id' => $this->tableId,
                    'field_id' => $field['fieldId'],
                    'row_number' => $rowNumber,
                    'field_value' => $data[$field['colNumber']] ?? 0,
                    'created_by' => $this->userId,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                    'action' => 'uploaded',
                ];
                $bulkData[] = $tmpData;
                if (count($bulkData) >= 3000) {
                    UploadRecordsIntoMultiTable::dispatch($bulkData);
                    $bulkData = [];
                }
            }
            //dd($dataFinal,$fieldsForThisTable['fields'],$bulkData);
            //$this->create($bulkData);
            //dd($bulkData);
            $rowNumber++;
            //var_dump($data);
        }

    }
}
