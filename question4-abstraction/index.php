<?php
declare(strict_types=1);

interface Exportable { public function export(array $rows): string; public function getFileExtension(): string; }
trait Timestampable { public function stamp(string $date): string { return 'Generated on ' . $date; } }
abstract class ReportExporter implements Exportable
{
    use Timestampable;
    public function __construct(protected string $title, protected string $date) {}
    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;
    protected function formatFooter(int $count): string { return "Records: $count\n" . $this->stamp($this->date); }
    final public function export(array $rows): string
    {
        $columns = $rows === [] ? [] : array_keys($rows[0]);
        $parts = [$this->formatHeader($columns)];
        foreach ($rows as $row) $parts[] = $this->formatRow($row);
        $parts[] = $this->formatFooter(count($rows));
        return implode("\n", $parts) . "\n";
    }
}
final class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string { return implode(',', $columns); }
    protected function formatRow(array $row): string { return implode(',', array_map(static fn(mixed $v): string => str_replace(',', '\\,', (string) $v), $row)); }
    public function getFileExtension(): string { return 'csv'; }
}
final class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string { return '# ' . $this->title . "\n\n| " . implode(' | ', $columns) . " |\n| " . implode(' | ', array_fill(0, count($columns), '---')) . ' |'; }
    protected function formatRow(array $row): string { return '| ' . implode(' | ', array_map(static fn(mixed $v): string => (string) $v, $row)) . ' |'; }
    public function getFileExtension(): string { return 'md'; }
}
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $output = __DIR__ . '/output';
    if (!is_dir($output) && !mkdir($output, 0777, true) && !is_dir($output)) throw new RuntimeException('Could not create output directory.');
    $path = $output . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}
$rows = [['Student' => 'Amoak Aaron', 'DCIT 201' => 82, 'MATH 101' => 74], ['Student' => 'Ama Mensah', 'DCIT 201' => 91, 'MATH 101' => 88], ['Student' => 'Kojo Addo', 'DCIT 201' => 67, 'MATH 101' => 79]];
$csv = new CsvExporter('Lab Scores', '2026-12-26');
$md = new MarkdownExporter('Lab Scores', '2026-12-26');
echo "CSV EXPORT\n" . $csv->export($rows);
echo "MARKDOWN EXPORT\n" . $md->export($rows);
echo 'Saved CSV: ' . saveReport($csv, $rows, 'lab-scores') . PHP_EOL;
echo 'Saved Markdown: ' . saveReport($md, $rows, 'lab-scores') . PHP_EOL;
try { new ReportExporter('Invalid', '2026-12-26'); } catch (Error $e) { echo 'Abstract ReportExporter rejected: ' . $e->getMessage() . PHP_EOL; }
