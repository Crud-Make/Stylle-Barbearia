<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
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
