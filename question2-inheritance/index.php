<?php
declare(strict_types=1);

class Product
{
    public function __construct(protected string $name, protected float $price, private string $sku) {}
    final public function getSku(): string { return $this->sku; }
    final public function getPrice(): float { return $this->price; }
    public function getSummary(): string { return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price); }
    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) throw new InvalidArgumentException('Discount must be between 0 and 100.');
        $this->price *= (1 - $percent / 100);
    }
}

class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate) { parent::__construct($name, $price, $sku); }
    public function isExpired(string $today): bool { return $this->expiryDate < $today; }
    public function getSummary(): string { return parent::getSummary() . ' - Expires: ' . $this->expiryDate; }
}

class ElectronicItem extends Product
{
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths) { parent::__construct($name, $price, $sku); }
    public function getSummary(): string { return parent::getSummary() . ' - Warranty: ' . $this->warrantyMonths . ' months'; }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageGb) { parent::__construct($name, $price, $sku, $warrantyMonths); }
    public function getSummary(): string { return parent::getSummary() . ' - Storage: ' . $this->storageGb . ' GB'; }
}

$expired = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2025-12-31');
$fresh = new FoodItem('Milk 1L', 18.50, 'FD-002', '2027-01-15');
$electronics = new ElectronicItem('Wireless Headphones', 450, 'EL-001', 12);
$phone = new SmartPhone('Campus Smartphone', 2500, 'PH-001', 24, 128);
echo $expired->getSummary() . PHP_EOL;
echo $fresh->getSummary() . PHP_EOL;
echo $electronics->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;
echo 'Expired food: ' . ($expired->isExpired('2026-01-01') ? 'true' : 'false') . PHP_EOL;
echo 'Fresh food expired: ' . ($fresh->isExpired('2026-01-01') ? 'true' : 'false') . PHP_EOL;
$phone->applyDiscount(10);
echo 'Discounted phone: ' . $phone->getSummary() . PHP_EOL;
echo 'SmartPhone is Product: ' . ($phone instanceof Product ? 'true' : 'false') . PHP_EOL;
echo 'SmartPhone parent: ' . get_parent_class($phone) . PHP_EOL;
echo 'SmartPhone SKU through getter: ' . $phone->getSku() . PHP_EOL;
