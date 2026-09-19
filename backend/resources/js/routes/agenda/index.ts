import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
import corte from './corte'
/**
* @see \App\Http\Controllers\Agenda\AgendaController::index
* @see app/Http/Controllers/Agenda/AgendaController.php:27
* @route '/agenda'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/agenda',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Agenda\AgendaController::index
* @see app/Http/Controllers/Agenda/AgendaController.php:27
* @route '/agenda'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Agenda\AgendaController::index
* @see app/Http/Controllers/Agenda/AgendaController.php:27
* @route '/agenda'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Agenda\AgendaController::index
* @see app/Http/Controllers/Agenda/AgendaController.php:27
* @route '/agenda'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Agenda\AgendaController::index
* @see app/Http/Controllers/Agenda/AgendaController.php:27
* @route '/agenda'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Agenda\AgendaController::index
* @see app/Http/Controllers/Agenda/AgendaController.php:27
* @route '/agenda'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Agenda\AgendaController::index
* @see app/Http/Controllers/Agenda/AgendaController.php:27
* @route '/agenda'
*/
indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

index.form = indexForm

/**
* @see \App\Http\Controllers\Agenda\AgendaController::marcar
* @see app/Http/Controllers/Agenda/AgendaController.php:37
* @route '/agenda'
*/
export const marcar = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: marcar.url(options),
    method: 'post',
})

marcar.definition = {
    methods: ["post"],
    url: '/agenda',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Agenda\AgendaController::marcar
* @see app/Http/Controllers/Agenda/AgendaController.php:37
* @route '/agenda'
*/
marcar.url = (options?: RouteQueryOptions) => {
    return marcar.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Agenda\AgendaController::marcar
* @see app/Http/Controllers/Agenda/AgendaController.php:37
* @route '/agenda'
*/
marcar.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: marcar.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Agenda\AgendaController::marcar
* @see app/Http/Controllers/Agenda/AgendaController.php:37
* @route '/agenda'
*/
const marcarForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: marcar.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Agenda\AgendaController::marcar
* @see app/Http/Controllers/Agenda/AgendaController.php:37
* @route '/agenda'
*/
marcarForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: marcar.url(options),
    method: 'post',
})

marcar.form = marcarForm

/**
* @see \App\Http\Controllers\Agenda\AgendaController::situacao
* @see app/Http/Controllers/Agenda/AgendaController.php:46
* @route '/agenda/{agendamento}/situacao'
*/
export const situacao = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: situacao.url(args, options),
    method: 'put',
})

situacao.definition = {
    methods: ["put"],
    url: '/agenda/{agendamento}/situacao',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Agenda\AgendaController::situacao
* @see app/Http/Controllers/Agenda/AgendaController.php:46
* @route '/agenda/{agendamento}/situacao'
*/
situacao.url = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { agendamento: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { agendamento: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            agendamento: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        agendamento: typeof args.agendamento === 'object'
        ? args.agendamento.id
        : args.agendamento,
    }

    return situacao.definition.url
            .replace('{agendamento}', parsedArgs.agendamento.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Agenda\AgendaController::situacao
* @see app/Http/Controllers/Agenda/AgendaController.php:46
* @route '/agenda/{agendamento}/situacao'
*/
situacao.put = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: situacao.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\Agenda\AgendaController::situacao
* @see app/Http/Controllers/Agenda/AgendaController.php:46
* @route '/agenda/{agendamento}/situacao'
*/
const situacaoForm = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: situacao.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Agenda\AgendaController::situacao
* @see app/Http/Controllers/Agenda/AgendaController.php:46
* @route '/agenda/{agendamento}/situacao'
*/
situacaoForm.put = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: situacao.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

situacao.form = situacaoForm

/**
* @see \App\Http\Controllers\Agenda\RemarcacaoController::remarcar
* @see app/Http/Controllers/Agenda/RemarcacaoController.php:20
* @route '/agenda/{agendamento}/horario'
*/
export const remarcar = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: remarcar.url(args, options),
    method: 'put',
})

remarcar.definition = {
    methods: ["put"],
    url: '/agenda/{agendamento}/horario',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Agenda\RemarcacaoController::remarcar
* @see app/Http/Controllers/Agenda/RemarcacaoController.php:20
* @route '/agenda/{agendamento}/horario'
*/
remarcar.url = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { agendamento: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { agendamento: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            agendamento: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        agendamento: typeof args.agendamento === 'object'
        ? args.agendamento.id
        : args.agendamento,
    }

    return remarcar.definition.url
            .replace('{agendamento}', parsedArgs.agendamento.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Agenda\RemarcacaoController::remarcar
* @see app/Http/Controllers/Agenda/RemarcacaoController.php:20
* @route '/agenda/{agendamento}/horario'
*/
remarcar.put = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: remarcar.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\Agenda\RemarcacaoController::remarcar
* @see app/Http/Controllers/Agenda/RemarcacaoController.php:20
* @route '/agenda/{agendamento}/horario'
*/
const remarcarForm = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: remarcar.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Agenda\RemarcacaoController::remarcar
* @see app/Http/Controllers/Agenda/RemarcacaoController.php:20
* @route '/agenda/{agendamento}/horario'
*/
remarcarForm.put = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: remarcar.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

remarcar.form = remarcarForm

const agenda = {
    index: Object.assign(index, index),
    marcar: Object.assign(marcar, marcar),
    situacao: Object.assign(situacao, situacao),
    remarcar: Object.assign(remarcar, remarcar),
    corte: Object.assign(corte, corte),
}

export default agenda