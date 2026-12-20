<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    protected $guarded = [];
    public function rental() { return $this->belongsTo(Rental::class); }
}
