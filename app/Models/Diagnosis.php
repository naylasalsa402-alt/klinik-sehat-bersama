<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnosis extends Model
{
    protected $table = 'diagnosis';
    protected $primaryKey = 'idDiagnosis';
    protected $guarded = [];

    public static function cariDiagnosis(string $kata) { return static::where('namaDiagnosis', 'like', "%$kata%")->get(); }
}
