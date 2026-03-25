# AGENTS.md

## Project Overview
PHP OOP application that generates N random numbers in a table. Implements PRG pattern, XSS protection, and server-side validation. Works without composer.

## File Structure
- `src/` - App.php, Request.php, RandomGenerator.php, Renderer.php
- `public/` - index.php (front controller)
- `views/` - form.php, results.php

## Build & Run Commands

```bash
# Development server
php -S localhost:8000 -t public/
```

## Code Style Guidelines

### General
- Standard: PSR-12
- `declare(strict_types=1);` in all PHP files
- UTF-8 encoding

### Imports & Namespaces
```php
<?php
declare(strict_types=1);

namespace App\Src;

use InvalidArgumentException;
use function array_map;
use function count;
```
- One `use` per line, alphabetically sorted
- Use `use function` and `use const` for functions/constants

### Formatting
- 4 spaces for indentation (no tabs)
- Max 120 characters per line
- Opening brace on same line (K&R style)
- Spaces around operators: `$a + $b`

### Types
- Always use type hints on methods
- Return types required for public methods
- Use `?Type` for nullable
- Use constructor property promotion (PHP 8+)

### Naming Conventions
- Classes: PascalCase (`RandomGenerator`)
- Methods: camelCase (`getInt()`)
- Properties: camelCase (`$numbers`)
- Constants: UPPER_SNAKE_CASE
- Files: match class name

### Control Flow
- **NEVER** use `switch`
- **NEVER** use `break` outside loops
- **NEVER** use infinite loops (`while(true)`)
- Prefer `foreach` over `for`
- Use `match` (PHP 8+) instead of switch

### Error Handling
```php
public function validateN(int $min, int $max): array
{
    if ($this->n < $min || $this->n > $max) {
        throw new InvalidArgumentException("n must be between {$min} and {$max}");
    }
    return ['valid' => true];
}
```
- Use specific exceptions
- Validate inputs at method start
- Never suppress errors with `@`

### Security
```php
// Always escape output
echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

// Validate inputs
$value = filter_var($input, FILTER_VALIDATE_INT);
```
- Escape all HTML output
- Validate and sanitize user input
- Use `random_int()` for random numbers

---

## Project-Specific Rules

### Required Constraints
- NO switch, NO break, NO infinite loops
- NO composer dependencies
- n: integer 1-1000 (required)
- min/max: optional, integers with min < max
- PRG pattern for form submission
- HTML escape all output (XSS prevention)

### Class Contracts

**Request.php**: Handle HTTP input
- `getInt(string $key, ?int $default): ?int`
- `validateN(int $min, int $max): array`

**RandomGenerator.php**: Generate random numbers
- `__construct(int $n, int $min = 1, int $max = 10000)`
- `generate(): array` - returns array of n random integers
- `getSum(): int`, `getAverage(): float`, `getMin(): int`, `getMax(): int`

**Renderer.php**: Render views with escaping
- `renderForm(array $data): string`
- `renderResults(array $numbers, array $stats, array $previousInput): string`

**App.php**: Coordinate flow, implement PRG
- `run(): void`

---

## Notes for Agents

1. Read existing code before modifying
2. Maintain single responsibility principle
3. No external dependencies allowed
4. Update this file when conventions change
