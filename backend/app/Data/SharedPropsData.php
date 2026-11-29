<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Data;

/**
 * Props que o HandleInertiaRequests compartilha com toda página.
 *
 * O tipo TypeScript (frontend/src/types/generated.ts) sai desta classe via
 * composer types:generate e alimenta o sharedPageProps do Inertia no front.
 */
final class SharedPropsData extends Data
{
    public function __construct(
        public string $name,
        /** Nome, logo e cor da barbearia desta instalação. */
        public MarcaData $marca,
        public AuthData $auth,
        public bool $sidebarOpen,
        /** Contas esperando liberação, para o contador da Equipe no menu (0 para quem não é dono). */
        public int $pedidosDeAcesso = 0,
        /** Se o menu mostra o Financeiro (só o dono). */
        public bool $verFinanceiro = false,
        /** Se a senha própria do Financeiro já foi criada (false: a primeira entrada cria). */
        public bool $financeiroTemSenha = false,
        /** Se o menu mostra o Fiado (dono e atendentes). */
        public bool $verFiado = false,
        /** Se o menu mostra o Meu painel (quem atende: barbeiro e dono que corta). */
        public bool $verMeuPainel = false,
        /** Se esta é a publicação do app do barbeiro (APP_AREA=barbeiro): o menu fica só com o Meu painel. */
        public bool $areaDoBarbeiro = false,
    ) {}
}
