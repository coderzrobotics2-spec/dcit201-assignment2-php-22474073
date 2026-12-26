<?php
// Name: Sachey Valikem Selorm, Student ID: 22474073, Question 4

declare(strict_types=1);

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "| " . implode(" | ", $columns) . " |";

        $separator = "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";

        return "# " . $this->title . PHP_EOL
            . PHP_EOL
            . $header . PHP_EOL
            . $separator;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}



