<?php
declare(strict_types=1);

final class StudentRecord
{
    public readonly string $studentId;
    private string $name;
    private array $scores = [];

    public function __construct(string $studentId, string $name)
    {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }
        $this->studentId = $studentId;
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $name;
    }

    public function getName(): string { return $this->name; }
    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode) || $score < 0 || $score > 100 || array_key_exists($courseCode, $this->scores)) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }
    public function getScore(string $courseCode): ?float { return $this->scores[$courseCode] ?? null; }
    public function getCourseCount(): int { return count($this->scores); }
    public function getAverage(): float { return $this->scores === [] ? 0.0 : round(array_sum($this->scores) / count($this->scores), 2); }
    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);
        if ($score === null) return 'N/A';
        return match (true) {
            $score >= 80 => 'A', $score >= 75 => 'B+', $score >= 70 => 'B', $score >= 65 => 'C+',
            $score >= 60 => 'C', $score >= 55 => 'D+', $score >= 50 => 'D', $score >= 45 => 'E', default => 'F',
        };
    }
}

function show(string $label, mixed $value): void { echo $label . ': ' . (is_bool($value) ? ($value ? 'true' : 'false') : (string) $value) . PHP_EOL; }

$record = new StudentRecord('22481937', '  Amoak Aaron  ');
show('Name', $record->getName());
show('Valid DCIT 201 score added', $record->addScore('DCIT 201', 82));
show('Valid MATH 101 score added', $record->addScore('MATH 101', 74));
show('Score above 100 rejected', $record->addScore('DCIT 202', 105));
show('Duplicate course rejected', $record->addScore('DCIT 201', 90));
show('Bad course code rejected', $record->addScore('dcit 203', 70));
show('Course count', $record->getCourseCount());
show('Average', number_format($record->getAverage(), 2));
show('DCIT 201 grade', $record->getGrade('DCIT 201'));
show('MATH 101 grade', $record->getGrade('MATH 101'));
show('Unknown course grade', $record->getGrade('STAT 101'));
try { $record->setName('   '); } catch (InvalidArgumentException $e) { show('Empty name rejected', $e->getMessage()); }
try { $record->scores['DCIT 203'] = 90; } catch (Error $e) { show('Private scores access rejected', $e->getMessage()); }
try { $record->studentId = '12345678'; } catch (Error $e) { show('Readonly student ID change rejected', $e->getMessage()); }
