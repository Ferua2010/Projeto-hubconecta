<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\CatalogItem;
use App\Models\Member;
use App\Models\Room;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Administrador (credenciais vindas do .env — nada hardcoded)
        $senha = config('hubconecta.admin_password') ?: Str::random(16);
        User::create([
            'name'     => config('hubconecta.admin_name'),
            'email'    => config('hubconecta.admin_email'),
            'password' => $senha,
        ]);
        if (! config('hubconecta.admin_password')) {
            $this->command->warn("ADMIN_PASSWORD não definido. Senha gerada: {$senha}");
        }

        // 2) Salas
        foreach ([
            ['Sala Alpha', 'sala_reuniao', 6, 45],
            ['Sala Beta', 'sala_reuniao', 10, 70],
            ['Auditório Central', 'auditorio', 60, 250],
            ['Estação Privativa 01', 'estacao_privativa', 2, 30],
            ['Estação Privativa 02', 'estacao_privativa', 4, 48],
        ] as [$nome, $tipo, $cap, $preco]) {
            Room::create(['name' => $nome, 'type' => $tipo, 'capacity' => $cap, 'price_per_hour' => $preco]);
        }

        // 3) Catálogo de produtos e serviços
        foreach ([
            ['Locação de projetor', 'Projetor Full HD com cabo HDMI.', 'servico', 'Equipamentos', 25.00, 'ativo', 60, null],
            ['Locação de microfone sem fio', 'Microfone de mão com receptor.', 'servico', 'Equipamentos', 20.00, 'ativo', 60, null],
            ['Gravação da reunião', 'Gravação em vídeo com entrega em nuvem.', 'servico', 'Equipamentos', 45.00, 'ativo', 60, null],
            ['Suporte técnico no evento', 'Técnico acompanhando a reunião.', 'servico', 'Serviços', 60.00, 'ativo', 60, null],
            ['Impressão colorida (folha)', 'Impressão A4 colorida.', 'servico', 'Escritório', 0.80, 'ativo', 5, null],
            ['Coffee break básico', 'Café, chá, suco e biscoitos (por pessoa).', 'produto', 'Alimentação', 18.50, 'ativo', null, 200],
            ['Coffee break premium', 'Inclui salgados e doces (por pessoa).', 'produto', 'Alimentação', 32.00, 'ativo', null, 120],
            ['Água mineral 500ml', 'Garrafa individual.', 'produto', 'Bebidas', 3.50, 'ativo', null, 500],
            ['Kit papelaria', 'Bloco, caneta e marca-texto.', 'produto', 'Escritório', 12.00, 'ativo', null, 80],
            ['Lousa digital (descontinuado)', 'Item inativo de exemplo.', 'servico', 'Equipamentos', 90.00, 'inativo', 60, null],
        ] as [$nome, $desc, $tipo, $cat, $preco, $status, $dur, $est]) {
            CatalogItem::create([
                'name' => $nome, 'description' => $desc, 'type' => $tipo, 'category' => $cat,
                'price' => $preco, 'status' => $status, 'duration_minutes' => $dur, 'stock' => $est,
            ]);
        }

        // 4) Membros (Faker pt_BR)
        Member::factory()->count(25)->create();

        // 5) Agendamentos (usa o service: total calculado e sem conflitos)
        $service = app(BookingService::class);
        $membros = Member::all();
        $salas = Room::all();
        $itens = CatalogItem::where('status', 'ativo')->get();

        for ($i = 0; $i < 20; $i++) {
            $passado = $i >= 15;
            $dias = $passado ? -(($i - 15) + 1) : intdiv($i, 5) + 1; // (sala, dia) sempre único
            $inicio = 8 + ($i % 4) * 2;
            $extras = $itens->shuffle()->take(random_int(0, 3))
                ->map(fn ($it) => ['catalog_item_id' => $it->id, 'quantity' => random_int(1, 4)])
                ->values()->all();

            $status = $passado ? 'concluido'
                : ($i === 14 ? 'cancelado' : fake()->randomElement(['pendente', 'confirmado']));

            $service->save([
                'member_id'  => $membros->random()->id,
                'room_id'    => $salas[$i % 5]->id,
                'date'       => now()->addDays($dias)->toDateString(),
                'start_time' => sprintf('%02d:00', $inicio),
                'end_time'   => sprintf('%02d:00', $inicio + 2),
                'status'     => $status,
                'items'      => $extras,
            ]);
        }
    }
}
