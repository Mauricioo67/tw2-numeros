<?php
declare(strict_types=1);

namespace App\Src;

use function filter_var;
use function is_array;

class Request
{
    private array $get;
    private array $post;
    private ?int $n = null;
    private ?int $min = null;
    private ?int $max = null;

    public function __construct(array $get, array $post)
    {
        $this->get = $get;
        $this->post = $post;
    }

    public function getInt(string $key, ?int $default = null): ?int
    {
        $source = $_SERVER['REQUEST_METHOD'] === 'POST' ? $this->post : $this->get;

        if (!isset($source[$key])) {
            return $default;
        }

        $value = filter_var($source[$key], FILTER_VALIDATE_INT);

        return $value === false ? $default : $value;
    }

    public function validateN(int $minAllowed, int $maxAllowed): array
    {
        $errors = [];

        $this->n = $this->getInt('n');
        $this->min = $this->getInt('min', 1);
        $this->max = $this->getInt('max', 10000);

        if ($this->n === null) {
            $errors['n'] = 'El campo n es requerido';
        } elseif ($this->n < $minAllowed || $this->n > $maxAllowed) {
            $errors['n'] = "El valor de n debe estar entre {$minAllowed} y {$maxAllowed}";
        }

        if ($this->min !== null && $this->max !== null && $this->min >= $this->max) {
            $errors['range'] = 'El valor mínimo debe ser menor que el máximo';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    public function getN(): ?int
    {
        return $this->n;
    }

    public function getMin(): int
    {
        return $this->min ?? 1;
    }

    public function getMax(): int
    {
        return $this->max ?? 10000;
    }

    public function all(): array
    {
        return [
            'n' => $this->n,
            'min' => $this->min,
            'max' => $this->max,
        ];
    }
}
