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
