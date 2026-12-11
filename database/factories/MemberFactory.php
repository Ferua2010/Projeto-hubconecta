<?php

namespace Database\Factories;

use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Member> */
class MemberFactory extends Factory
{
    public function definition(): array
    {
        $br = fake('pt_BR');
        $empresa = $br->boolean(40);

        return [
            'name'     => $empresa ? $br->company() : $br->name(),
            'cpf_cnpj' => $empresa ? $br->unique()->cnpj(false) : $br->unique()->cpf(false),
            'email'    => $br->unique()->safeEmail(),
            'phone'    => sprintf('(%02d) 9%04d-%04d', $br->numberBetween(11, 99), $br->numberBetween(0, 9999), $br->numberBetween(0, 9999)),
            'plan'     => $br->randomElement(array_keys(Member::PLANS)),
        ];
    }
}
