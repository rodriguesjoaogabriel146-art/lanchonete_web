<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Status;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            [ 'ref' => 'PENDENTE',  'name' => 'Pendente' ],
            [ 'ref' => 'EM_ANDAMENTO', 'name' => 'Em andamento' ],
            [ 'ref' => 'CONCLUIDO', 'name' => 'Concluído' ],
            [ 'ref' => 'CANCELADO', 'name' => 'Cancelado' ],
        ];

        foreach ($statuses as $status) {
            Status::updateOrCreate(
                ['ref' => $status['ref']],
                ['name' => $status['name']]
            );
        }
    }
}
