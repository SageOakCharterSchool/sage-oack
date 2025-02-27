<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportPermission extends Model
{
    use HasFactory;

    protected $table = "report_permissions";
    protected $fillable = [
        'cycle_id',
        'report_id',
        'permissions',
        'created_by',
    ];

    protected function getReportPermissions($reportId) {
        return $this->where('report_id',$reportId)->first();
    }

    protected function saveReportPermissions($request) {
        $cycle = Cycle::getCurrentCycle();
        $reportPermissions = $this->getReportPermissions($request->reportId);
        if (!$reportPermissions) {
            $data = [
                'cycle_id' => $cycle->id,
                'report_id' => $request->reportId,
                'permissions' => $request->permissions,
                'created_by' => \Auth::user()->id,
            ];
            $this->create($data);
        } else {
            $reportPermissions->permissions = $request->permissions;
            $reportPermissions->save();
        }
    }

    protected function evaluatePermissions($reportId) {
        if (\Auth::user()->role_as == 1) { // admins
            return true;
        }
        $reportPermissions = $this->getReportPermissions($reportId);
        if (!$reportPermissions) {  // no permissions for that report
            return false;
        }
        if ($reportPermissions->permissions == "") {
            return false; // no permissions for that report
        }
        $reportPermissionsArray = explode(",",$reportPermissions->permissions);
        if (!isset($reportPermissions[\Auth::user()->role_as])) {
            return false; // no permissions for that report for current user
        }
        return true;
    }
}
