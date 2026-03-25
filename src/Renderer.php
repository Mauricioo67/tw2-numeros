<?php
declare(strict_types=1);

namespace App\Src;

class Renderer
{
    public function renderForm(array $data = []): string
    {
        $n = $data['n'] ?? '';
        $min = $data['min'] ?? '';
        $max = $data['max'] ?? '';
        $errors = $data['errors'] ?? [];

        $errorMessages = '';
        foreach ($errors as $field => $message) {
            $messageEscaped = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
            $errorMessages .= "<div class=\"error-message\">{$messageEscaped}</div>";
        }

        $nEscaped = htmlspecialchars((string)$n, ENT_QUOTES, 'UTF-8');
        $minEscaped = htmlspecialchars((string)$min, ENT_QUOTES, 'UTF-8');
        $maxEscaped = htmlspecialchars((string)$max, ENT_QUOTES, 'UTF-8');

        ob_start();
        include __DIR__ . '/../views/form.php';
        return ob_get_clean();
    }

    public function renderResults(array $numbers, array $stats, array $previousInput = []): string
    {
        $tableRows = '';
        foreach ($numbers as $index => $number) {
            $indexEscaped = htmlspecialchars((string)($index + 1), ENT_QUOTES, 'UTF-8');
            $numberEscaped = htmlspecialchars((string)$number, ENT_QUOTES, 'UTF-8');
            $tableRows .= "<tr><td>{$indexEscaped}</td><td>{$numberEscaped}</td></tr>";
        }

        $sumEscaped = htmlspecialchars(number_format($stats['sum'], 0, ',', '.'), ENT_QUOTES, 'UTF-8');
        $avgEscaped = htmlspecialchars(number_format($stats['average'], 2, ',', '.'), ENT_QUOTES, 'UTF-8');
        $minEscaped = htmlspecialchars((string)$stats['min'], ENT_QUOTES, 'UTF-8');
        $maxEscaped = htmlspecialchars((string)$stats['max'], ENT_QUOTES, 'UTF-8');

        ob_start();
        include __DIR__ . '/../views/results.php';
        return ob_get_clean();
    }
}
