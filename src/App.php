<?php
declare(strict_types=1);

namespace App\Src;

class App
{
    private Request $request;
    private Renderer $renderer;

    public function __construct(Request $request, Renderer $renderer)
    {
        $this->request = $request;
        $this->renderer = $renderer;
    }

    public function run(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        } else {
            $this->handleGet();
        }
    }

    private function handlePost(): void
    {
        $validation = $this->request->validateN(1, 1000);

        if (!$validation['valid']) {
            $_SESSION['errors'] = $validation['errors'];
            $_SESSION['previous_input'] = $this->request->all();
            $this->redirectToGet();
            return;
        }

        $generator = new RandomGenerator(
            $this->request->getN(),
            $this->request->getMin(),
            $this->request->getMax()
        );

        $numbers = $generator->generate();

        $_SESSION['results'] = [
            'numbers' => $numbers,
            'stats' => [
                'sum' => $generator->getSum(),
                'average' => $generator->getAverage(),
                'min' => $generator->getMin(),
                'max' => $generator->getMax(),
            ],
        ];
        $_SESSION['previous_input'] = $this->request->all();

        $this->redirectToGet();
    }

    private function handleGet(): void
    {
        $previousInput = $_SESSION['previous_input'] ?? [];
        $errors = $_SESSION['errors'] ?? [];
        $results = $_SESSION['results'] ?? null;

        unset($_SESSION['errors']);
        unset($_SESSION['results']);

        if ($results !== null) {
            echo $this->renderer->renderResults(
                $results['numbers'],
                $results['stats'],
                $previousInput
            );
            return;
        }

        echo $this->renderer->renderForm([
            'n' => $previousInput['n'] ?? '',
            'min' => $previousInput['min'] ?? '',
            'max' => $previousInput['max'] ?? '',
            'errors' => $errors,
        ]);
    }

    private function redirectToGet(): void
    {
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }
}
