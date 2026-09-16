<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Presets de arquitetura do Pest
|--------------------------------------------------------------------------
|
| php: nada de funções de depuração (dd, var_dump, print_r...) em código da aplicação.
| security: nada de funções inseguras (md5, rand, eval, unserialize...).
| laravel: convenções de pasta e sufixo (Controllers, Requests, Models, Providers...), sem
|   env() fora de config/ e sem dd/dump. Sem exceções até aqui; se surgir, justificar ao lado.
|
| O preset "strict" fica de fora: exige toda classe final e proíbe método protegido, o que
| briga com Models (casts() é protegido) e com o starter kit. Dele, só entram strict_types e
| comparação estrita, logo abaixo.
|
*/

arch('php')->preset()->php();

arch('security')->preset()->security();

arch('laravel')->preset()->laravel();

arch('strict types in every application file')
    ->expect('App')
    ->toUseStrictTypes();

arch('strict equality in every application file')
    ->expect('App')
    ->toUseStrictEquality();
