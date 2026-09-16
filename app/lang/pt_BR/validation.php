<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Mensagens de validação em português
|--------------------------------------------------------------------------
|
| Só as regras que a aplicação usa. Uma regra sem tradução aqui cai na mensagem em inglês do
| framework (fallback_locale). Os schemas Zod do front (resources/js/schemas) repetem estes
| textos: mudou aqui, muda lá e no teste Pest que fixa a mensagem.
|
*/

return [
    'array' => 'O campo :attribute deve ser uma lista.',
    'between' => [
        'numeric' => 'O campo :attribute deve estar entre :min e :max.',
    ],
    'boolean' => 'O campo :attribute deve ser verdadeiro ou falso.',
    'decimal' => 'O campo :attribute deve ter no máximo 2 casas decimais.',
    'email' => 'O campo :attribute deve ser um endereço de e-mail válido.',
    'enum' => 'O valor selecionado para :attribute é inválido.',
    'integer' => 'O campo :attribute deve ser um número inteiro.',
    'max' => [
        'numeric' => 'O campo :attribute não pode ser maior que :max.',
        'string' => 'O campo :attribute não pode ter mais de :max caracteres.',
    ],
    'min' => [
        'array' => 'O campo :attribute deve ter pelo menos :min item.',
        'numeric' => 'O campo :attribute deve ser pelo menos :min.',
    ],
    'numeric' => 'O campo :attribute deve ser um número.',
    'regex' => 'O campo :attribute tem um formato inválido.',
    'required' => 'O campo :attribute é obrigatório.',
    'string' => 'O campo :attribute deve ser um texto.',
    'unique' => 'Este :attribute já está em uso.',

    'attributes' => [
        'name' => 'nome',
        'email' => 'e-mail',
        'nome' => 'nome',
        'categoria' => 'categoria',
        'preco' => 'preço',
        'duracao_min' => 'duração',
        'telefone' => 'telefone',
        'observacao' => 'observação',
        'papel' => 'papel',
        'nivel' => 'nível',
        'periodo' => 'período',
        'faixas' => 'faixas',
        'faixas.*.a_partir_de' => 'a partir de',
        'faixas.*.percentual' => 'percentual',
    ],
];
