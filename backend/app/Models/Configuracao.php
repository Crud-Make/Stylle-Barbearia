<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ConfiguracaoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Configuração geral da barbearia, em chave e valor JSON.
 *
 * @property string $chave
 * @property mixed $valor
 */
#[Table('configuracoes', key: 'chave', keyType: 'string', incrementing: false, timestamps: false)]
#[Fillable(['chave', 'valor'])]
class Configuracao extends Model
{
    /** @use HasFactory<ConfiguracaoFactory> */
    use HasFactory;

    /** Chave da senha própria do Financeiro; o valor é {"hash": "<bcrypt>"} (docs/negocio.md, 28/09). */
    public const string SENHA_DO_FINANCEIRO = 'financeiro.senha';

    /** O hash da senha do Financeiro, ou null enquanto o dono não criou a senha. */
    public static function senhaDoFinanceiro(): ?string
    {
        $valor = self::query()->find(self::SENHA_DO_FINANCEIRO)?->valor;
        $hash = is_array($valor) ? ($valor['hash'] ?? null) : null;

        return is_string($hash) ? $hash : null;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'valor' => 'json',
        ];
    }
}
