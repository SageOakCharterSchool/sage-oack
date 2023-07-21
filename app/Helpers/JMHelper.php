<?php


namespace App\Helpers;
use Illuminate\Http\Request;

class JMHelper
{
    public static function JMEncrypt($var)
    {
        if (getenv("APP_ENV") == "PROD") {
            return encrypt($var); //HIPPA & ERPA
        } else {
            return $var; //HIPPA & ERPA
        }
    }
    public static function JMDecrypt($var)
    {
        if (getenv("APP_ENV") == "PROD") {
            return decrypt($var); //HIPPA & ERPA
        } else {
            return $var; //HIPPA & ERPA
        }
    }
    public static function JMCalculate($row,$column1, $column2, $operation)
    {
        $return = 0;
        if ($row) {
            if ($operation == "-") {
                $return = (float)$row[$column1] - (float)$row[$column2];
            }
        }
        return $return;
    }
    public static function JMGetValues($rows,$column)
    {
        $return = "";

        if ($rows && $rows->isNotEmpty()) {
            if (count($rows) > 1) {
                foreach ($rows as $row) {
                    if (!empty($row->{$column})) {
                        $return .=   $row->{$column} ."<br>";
                    }
                }
            } else {
                foreach ($rows as $row) {
                    if (!empty($row->{$column})) {
                        $return = $row->{$column};
                    }
                }
            }
        }
        return $return;
    }

}
