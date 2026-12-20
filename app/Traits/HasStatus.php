<?php
namespace App\Traits;

// Trait: perilaku status yang dipakai ulang oleh unit alat & operator
trait HasStatus
{
    public function isAvailable(): bool { return $this->status === 'tersedia'; }

    public function setStatus(string $status): static
    {
        $this->status = $status;
        $this->save();
        return $this;
    }
}
