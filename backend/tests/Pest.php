<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Models\Agendamento;
use App\Models\PagamentoDoLink;
use App\Models\Profissional;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Caso de teste
|--------------------------------------------------------------------------
|
| As closures de test()/it() são ligadas a uma classe de caso de teste do PHPUnit.
| Os testes de Feature sobem a aplicação Laravel (Tests\TestCase) e recriam o banco
| a cada teste. Os de Unit ficam no PHPUnit\Framework\TestCase puro: lógica sem
| framework, sem banco.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Equipe
|--------------------------------------------------------------------------
*/

/**
 * Usuário com login ligado a um profissional ativo com o papel dado.
 */
function usuarioDaEquipe(Papel $papel = Papel::Dono): User
{
    $user = User::factory()->create();

    Profissional::factory()->for($user)->create(['papel' => $papel]);

    return $user;
}

/*
|--------------------------------------------------------------------------
| Fotos da equipe
|--------------------------------------------------------------------------
*/

/**
 * Arquivo enviado com os bytes mínimos que o fileinfo reconhece como o tipo pedido. Sem GD na
 * máquina, UploadedFile::fake()->image() não funciona; o Laravel só confere o tipo pelo conteúdo.
 */
function fotoDeTeste(string $tipo = 'png', ?int $kilobytes = null): UploadedFile
{
    $conteudo = match ($tipo) {
        'png' => (string) base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==', true),
        'jpg' => "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01\x00\x00\x01\x00\x01\x00\x00\xFF\xD9",
        'webp' => 'RIFF'.pack('V', 26).'WEBPVP8L'.pack('V', 13)."\x2f\x00\x00\x00\x10\x07\x10\x11\x11\x88\x88\xfe\x07\x00",
        'gif' => "GIF89a\x01\x00\x01\x00\x80\x00\x00\x00\x00\x00\xff\xff\xff!\xf9\x04\x01\x00\x00\x00\x00,\x00\x00\x00\x00\x01\x00\x01\x00\x00\x02\x02D\x01\x00;",
        default => "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF",
    };
    $arquivo = UploadedFile::fake()->createWithContent("foto.{$tipo}", $conteudo);

    return $kilobytes === null ? $arquivo : $arquivo->size($kilobytes);
}

/**
 * Disco falso no lugar do disco de fotos (config filesystems.fotos).
 */
function discoDeFotosFalso(): Filesystem
{
    return Storage::fake(Config::string('filesystems.fotos'));
}

/*
|--------------------------------------------------------------------------
| Link com pagamento
|--------------------------------------------------------------------------
*/

/**
 * Horário de 30 minutos marcado pelo link e guardado esperando o Pix, já gerado no gateway falso.
 * A reserva vence $minutos depois de agora (negativo: já venceu).
 *
 * @param  array<string, mixed>  $pagamento
 */
function horarioGuardadoPeloLink(Profissional $barbeiro, string $inicio = '2026-09-17 10:00', int $minutos = 15, array $pagamento = []): PagamentoDoLink
{
    $comeco = CarbonImmutable::parse($inicio, 'America/Sao_Paulo')->utc();
    $agendamento = Agendamento::factory()->for($barbeiro)->aguardandoPagamento()->create([
        'inicio' => $comeco,
        'fim' => $comeco->addMinutes(30),
        'reservado_ate' => now()->addMinutes($minutos),
    ]);

    return PagamentoDoLink::factory()->gerado()->for($agendamento)->create(['expira_em' => now()->addMinutes($minutos), ...$pagamento]);
}
