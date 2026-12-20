<?php
namespace App\Models;

use App\Traits\HasStatus;
use Illuminate\Database\Eloquent\Model;

class Operator extends Model
{
    use HasStatus;
    protected $guarded = [];
    public function rentals() { return $this->hasMany(Rental::class); }
}
