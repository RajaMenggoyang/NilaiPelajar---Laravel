<?php

namespace App\Traits;

trait CaptchaTrait
{
    /**
     * Generate a new Math CAPTCHA question and store the answer in the session.
     *
     * @return string The math question (e.g., "5 + 3 = ?")
     */
    protected function generateMathCaptcha()
    {
        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        $operators = ['+', '-', '*'];
        $operator = $operators[array_rand($operators)];

        switch ($operator) {
            case '+':
                $answer = $num1 + $num2;
                break;
            case '-':
                // Ensure positive result for simplicity
                if ($num1 < $num2) {
                    $temp = $num1;
                    $num1 = $num2;
                    $num2 = $temp;
                }
                $answer = $num1 - $num2;
                break;
            case '*':
                $answer = $num1 * $num2;
                break;
        }

        session(['captcha_answer' => $answer]);

        return "$num1 $operator $num2 = ?";
    }

    /**
     * Validate the user's Math CAPTCHA answer.
     *
     * @param  int|string  $userAnswer
     * @return bool
     */
    protected function validateMathCaptcha($userAnswer)
    {
        $correctAnswer = session('captcha_answer');
        return (int) $userAnswer === (int) $correctAnswer;
    }
}
