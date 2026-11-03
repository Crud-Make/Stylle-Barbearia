<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Mensagens de validação em português
|--------------------------------------------------------------------------
|
| Só as regras que a aplicação e o Fortify usam. Uma regra sem tradução aqui cai na mensagem em inglês do
| framework (fallback_locale). Os schemas Zod do front (frontend/src/schemas) repetem estes
| textos: mudou aqui, muda lá e no teste Pest que fixa a mensagem.
|
*/

return [
    'array' => 'O campo :attribute deve ser uma lista.',
    'between' => [
        'numeric' => 'O campo :attribute deve estar entre :min e :max.',
    ],
    'boolean' => 'O campo :attribute deve ser verdadeiro ou falso.',
    'confirmed' => 'A confirmação do campo :attribute não confere.',
    'current_password' => 'A senha está incorreta.',
    'date_format' => 'O campo :attribute não é uma data válida.',
    'decimal' => 'O campo :attribute deve ter no máximo 2 casas decimais.',
    'email' => 'O campo :attribute deve ser um endereço de e-mail válido.',
    'enum' => 'O valor selecionado para :attribute é inválido.',
    'exists' => 'O :attribute escolhido não existe ou está inativo.',
    'integer' => 'O campo :attribute deve ser um número inteiro.',
    'max' => [
        'numeric' => 'O campo :attribute não pode ser maior que :max.',
        'string' => 'O campo :attribute não pode ter mais de :max caracteres.',
    ],
    'min' => [
        'array' => 'O campo :attribute deve ter pelo menos :min item.',
        'numeric' => 'O campo :attribute deve ser pelo menos :min.',
        'string' => 'O campo :attribute deve ter pelo menos :min caracteres.',
    ],
    'numeric' => 'O campo :attribute deve ser um número.',
    'password' => [
        'letters' => 'O campo :attribute deve ter pelo menos uma letra.',
        'mixed' => 'O campo :attribute deve ter pelo menos uma letra maiúscula e uma minúscula.',
        'numbers' => 'O campo :attribute deve ter pelo menos um número.',
        'symbols' => 'O campo :attribute deve ter pelo menos um símbolo.',
        'uncompromised' => 'Esta :attribute apareceu num vazamento de dados. Escolha outra.',
    ],
    'present' => 'O campo :attribute deve ser enviado.',
    'regex' => 'O campo :attribute tem um formato inválido.',
    'required' => 'O campo :attribute é obrigatório.',
    'string' => 'O campo :attribute deve ser um texto.',
    'unique' => 'Este :attribute já está em uso.',
    'uuid' => 'O campo :attribute é inválido.',

    'attributes' => [
        'name' => 'nome',
        'usuario' => 'usuário',
        'login' => 'usuário',
        'email' => 'e-mail',
        'password' => 'senha',
        'current_password' => 'senha atual',
        'code' => 'código',
        'recovery_code' => 'código de recuperação',
        'nome' => 'nome',
        'categoria' => 'categoria',
        'preco' => 'preço',
        'duracao_min' => 'duração',
        'telefone' => 'telefone',
        'observacao' => 'observação',
        'descricao' => 'descrição',
        'servico_id' => 'serviço',
        'foto' => 'foto',
        'estilo_de_corte_id' => 'corte',
        'valor_abertura' => 'valor de abertura',
        'valor_contado' => 'dinheiro contado',
        'valor' => 'valor',
        'descricao' => 'descrição',
        'forma_pagamento' => 'forma de pagamento',
        'profissional_id' => 'profissional',
        'descontar_da_comissao' => 'descontar da comissão',
        'chave_idempotencia' => 'chave do envio',
        'servicos' => 'serviços',
        'servicos.*' => 'serviço',
        'caixinha' => 'caixinha',
        'cliente_id' => 'cliente',
        'indicado_nome' => 'nome do indicado',
        'papel' => 'papel',
        'nivel' => 'nível',
        'periodo' => 'período',
        'faixas' => 'faixas',
        'faixas.*.a_partir_de' => 'a partir de',
        'faixas.*.percentual' => 'percentual',
        'remover_foto' => 'remover foto',
        'produto_id' => 'bebida',
        'quantidade' => 'quantidade',
        'itens' => 'itens',
        'itens.*.produto_id' => 'bebida',
        'itens.*.quantidade' => 'quantidade',
        'estoque' => 'estoque contado',
        'motivo' => 'motivo',
        'janela' => 'período',
        'data' => 'data',
    ],
    'custom' => [
        'usuario' => [
            'regex' => 'Use só letras minúsculas, números, ponto ou sublinhado, sem espaço.',
        ],
    ],
];
