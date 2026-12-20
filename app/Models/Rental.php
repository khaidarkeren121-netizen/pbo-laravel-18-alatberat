<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $guarded = [];
    protected $casts = ['start_date' => 'date', 'due_date' => 'date', 'returned_at' => 'date'];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function operator() { return $this->belongsTo(Operator::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function inspections() { return $this->hasMany(Inspection::class); }

    public function getEquipmentAttribute(): ?HeavyEquipment { return HeavyEquipment::findUnit($this->equipment_id); }
    public function isLate(): bool { return $this->status === 'berjalan' && $this->due_date->isPast() && !$this->due_date->isToday(); }
}
