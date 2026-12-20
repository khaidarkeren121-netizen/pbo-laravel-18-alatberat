<?php
namespace App\Domain;

use Carbon\Carbon;

class RentalPeriod
{
    private Carbon $start;
    private int $days;

    public function __construct(Carbon $start, int $days)
    {
        $this->start = $start->copy()->startOfDay();
        $this->setDays($days);
    }

    public function getDays(): int { return $this->days; }

    public function setDays(int $days): void
    {
        if ($days < 1 || $days > 90) {
            throw new \App\Exceptions\InvalidRentalException('Durasi sewa harus 1-90 hari.');
        }
        $this->days = $days;
    }

    public function dueDate(): Carbon { return $this->start->copy()->addDays($this->days); }

    public function lateDays(Carbon $returned): int
    {
        return max(0, (int) $this->dueDate()->diffInDays($returned->copy()->startOfDay(), false));
    }
}
