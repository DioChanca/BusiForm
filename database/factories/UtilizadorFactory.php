<?php

namespace Database\Factories;

use App\Models\Utilizador;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Utilizador> */
class UtilizadorFactory extends Factory
{
    protected $model = Utilizador::class;

    public function definition(): array
    {
        $nome = fake()->name();

        return [
            'nome' => $nome,
            'nome_utilizador' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'telefone' => null,
            'foto_path' => null,
            'perfil' => 'consultor',
            'password' => 'password',
            'alterar_password' => false,
            'password_temporaria_expira_em' => null,
        ];
    }
}
