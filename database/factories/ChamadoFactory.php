<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ChamadoFactory extends Factory
{
    public function definition()
    {
        return [

            // Campos obrigatórios
            'protocolo'       => strtoupper($this->faker->bothify('PC#######')),
            'solicitante_id'  => 1, // Ajuste se quiser
            'tipo_coleta'     => $this->faker->randomElement([
                'COLETA', 'RETIRADA', 'TRANSFERENCIA'
            ]),

            // Prioridades válidas da tabela
            'prioridade' => $this->faker->randomElement([
                'AMBULATORIAL', 'BAIXA', 'MEDIA', 'ALTA', 'URGENTE'
            ]),

            'status' => $this->faker->randomElement([
                'ABERTO', 'EM_ANDAMENTO', 'FINALIZADO'
            ]),

            // Campos opcionais (NULL por padrão)
            'prontuario'       => $this->faker->optional()->numerify('#########'),
            'solicitante_nome' => $this->faker->optional()->name(),
            'leito_unidade' => $this->faker->randomElement([
    'Leito 1', 'Leito 2', 'Leito 3', 'Observação', 'UTI 1', 'UTI 2'
]),


            'inicio_coleta_at' => $this->faker->optional()->dateTimeBetween('-10 days', 'now'),
            'fim_coleta_at'    => $this->faker->optional()->dateTimeBetween('-10 days', 'now'),
            'fechado_em'       => $this->faker->optional()->dateTimeBetween('-10 days', 'now'),

            // Datas padrão Laravel
            'created_at' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'updated_at' => now(),
        ];
    }
}
