<?php
declare(strict_types=1);

enum Network: string { case MTN = 'MTN'; case Telecel = 'Telecel'; case AirtelTigo = 'AirtelTigo'; }
interface PaymentMethod { public function getName(): string; public function getFee(float $amount): float; }
final class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone) { if (!preg_match('/^0\d{9}$/', $phone)) throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.'); }
    public function getName(): string { return 'Mobile Money (' . $this->network->value . ', ' . substr($this->phone, 0, 3) . '****' . substr($this->phone, -3) . ')'; }
    public function getFee(float $amount): float { return $amount * 0.01; }
}
final class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber) {}
    public function getName(): string { return 'Card (****' . substr(preg_replace('/\D/', '', $this->cardNumber), -4) . ')'; }
    public function getFee(float $amount): float { return $amount * 0.025; }
}
final class CashPayment implements PaymentMethod { public function getName(): string { return 'Cash'; } public function getFee(float $amount): float { return 0.0; } }
final class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName) {}
    public function getName(): string { return 'Bank Transfer (' . $this->bankName . ')'; }
    public function getFee(float $amount): float { return 3.50; }
}
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    return sprintf('%s: Amount GHS %.2f, Fee GHS %.2f, Total GHS %.2f', $method->getName(), $amount, $fee, $amount + $fee);
}
$methods = [new MobileMoney(Network::MTN, '0241234567'), new CardPayment('4111111111111111'), new CashPayment(), new BankTransfer('GCB Bank')];
$totalFees = 0.0;
foreach ($methods as $method) { echo checkout($method, 200) . PHP_EOL; $totalFees += $method->getFee(200); }
echo 'Total fees: GHS ' . number_format($totalFees, 2) . PHP_EOL;
try { new MobileMoney(Network::Telecel, '12345'); } catch (InvalidArgumentException $e) { echo 'Invalid mobile money rejected: ' . $e->getMessage() . PHP_EOL; }
