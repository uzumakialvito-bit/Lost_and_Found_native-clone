<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class AmikomEmail implements ValidationRule
{
    /**
     * Run the validation rule.
     * Hanya mengizinkan email dengan domain @students.amikom.ac.id atau @amikom.ac.id
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!preg_match('/^[a-zA-Z0-9.]+@(students\.)?amikom\.ac\.id$/', $value)) {
            $fail('Email harus menggunakan email institusi Amikom (@students.amikom.ac.id atau @amikom.ac.id).');
        }
    }
}
