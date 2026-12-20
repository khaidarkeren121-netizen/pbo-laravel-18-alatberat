<?php
namespace App\Interfaces;

interface RentalTariffInterface
{
    public function calculateRental(int $days): float;
    public function mobilizationFee(): float;
    public function calculatePenalty(int $lateDays): float;
}
