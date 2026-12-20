<?php
namespace App\Domain;

// final: tidak boleh diwariskan. Encapsulation: properti private + getter/setter.
final class RentalInvoice
{
    private static int $active = 0;
    private float $penalty = 0;
    private float $damageFee = 0;

    public function __construct(private float $rentalFee, private float $mobilizationFee)
    {
        self::$active++;
    }

    public function __destruct() { self::$active--; }

    public static function activeCount(): int { return self::$active; }

    public function getPenalty(): float { return $this->penalty; }
    public function setPenalty(float $v): void { $this->penalty = max(0, $v); }
    public function getDamageFee(): float { return $this->damageFee; }
    public function setDamageFee(float $v): void { $this->damageFee = max(0, $v); }

    public function total(): float
    {
        return $this->rentalFee + $this->mobilizationFee + $this->penalty + $this->damageFee;
    }
}
