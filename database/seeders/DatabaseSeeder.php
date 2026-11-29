<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create(['name' => 'Administrador Mestre', 'email' => 'master@teste.com', 'role' => 'master']);
        User::factory()->create(['name' => 'Administrador', 'email' => 'admin@teste.com', 'role' => 'admin']);
        User::factory()->create(['name' => 'Participante', 'email' => 'user@teste.com']);

        Event::create(['title' => 'Semana de Tecnologia IFPR', 'description' => 'Palestras, minicursos e apresentação de trabalhos sobre desenvolvimento web, mobile e dados.', 'date' => now()->addDays(20)]);
        Event::create(['title' => 'Congresso de Iniciação Científica', 'description' => 'Apresentação dos projetos de pesquisa e extensão dos estudantes do campus.', 'date' => now()->addDays(45)]);
        Event::create(['title' => 'Mostra de Projetos Integradores', 'description' => 'Exposição dos projetos finais das disciplinas do semestre.', 'date' => now()->subDays(10)]);
    }
}
