<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CpfCnpj implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $d = preg_replace('/\D/', '', (string) $value);

        $valido = match (strlen($d)) {
            11 => $this->cpf($d),
            14 => $this->cnpj($d),
            default => false,
        };

        if (! $valido) {
            $fail('O :attribute informado não é um CPF ou CNPJ válido.');
        }
    }

    private function cpf(string $d): bool
    {
        if (preg_match('/^(\d)\1{10}$/', $d)) {
            return false;
        }
        for ($t = 9; $t < 11; $t++) {
            $soma = 0;
            for ($i = 0; $i < $t; $i++) {
                $soma += (int) $d[$i] * (($t + 1) - $i);
            }
            $dv = ((10 * $soma) % 11) % 10;
            if ((int) $d[$t] !== $dv) {
                return false;
            }
        }
        return true;
    }

    private function cnpj(string $d): bool
    {
        if (preg_match('/^(\d)\1{13}$/', $d)) {
            return false;
        }
        foreach ([[12, [5,4,3,2,9,8,7,6,5,4,3,2]], [13, [6,5,4,3,2,9,8,7,6,5,4,3,2]]] as [$pos, $pesos]) {
            $soma = 0;
            foreach ($pesos as $i => $peso) {
                $soma += (int) $d[$i] * $peso;
            }
            $resto = $soma % 11;
            $dv = $resto < 2 ? 0 : 11 - $resto;
            if ((int) $d[$pos] !== $dv) {
                return false;
            }
        }
        return true;
    }
}
