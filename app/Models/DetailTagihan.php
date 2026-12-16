<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTagihan extends Model
{
    protected $table = 'detail_tagihan';
    protected $primaryKey = 'idDetailTagihan';
    protected $guarded = [];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class, 'idTagihan', 'idTagihan');
    }

    public function detailKlaim()
    {
        return $this->hasMany(DetailKlaim::class, 'idDetailTagihan', 'idDetailTagihan');
    }

    public function hitungSubtotal(): float { return (float) $this->subtotal; }
}
