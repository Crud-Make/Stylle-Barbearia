import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Cardapio\EscolhaDeCorteController::edit
* @see app/Http/Controllers/Cardapio/EscolhaDeCorteController.php:24
* @route '/agenda/{agendamento}/corte'
*/
export const edit = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/agenda/{agendamento}/corte',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Cardapio\EscolhaDeCorteController::edit
* @see app/Http/Controllers/Cardapio/EscolhaDeCorteController.php:24
* @route '/agenda/{agendamento}/corte'
*/
edit.url = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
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

    return edit.definition.url
            .replace('{agendamento}', parsedArgs.agendamento.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cardapio\EscolhaDeCorteController::edit
* @see app/Http/Controllers/Cardapio/EscolhaDeCorteController.php:24
* @route '/agenda/{agendamento}/corte'
*/
edit.get = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cardapio\EscolhaDeCorteController::edit
* @see app/Http/Controllers/Cardapio/EscolhaDeCorteController.php:24
* @route '/agenda/{agendamento}/corte'
*/
edit.head = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Cardapio\EscolhaDeCorteController::edit
* @see app/Http/Controllers/Cardapio/EscolhaDeCorteController.php:24
* @route '/agenda/{agendamento}/corte'
*/
const editForm = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cardapio\EscolhaDeCorteController::edit
* @see app/Http/Controllers/Cardapio/EscolhaDeCorteController.php:24
* @route '/agenda/{agendamento}/corte'
*/
editForm.get = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cardapio\EscolhaDeCorteController::edit
* @see app/Http/Controllers/Cardapio/EscolhaDeCorteController.php:24
* @route '/agenda/{agendamento}/corte'
*/
editForm.head = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

edit.form = editForm

/**
* @see \App\Http\Controllers\Cardapio\EscolhaDeCorteController::update
* @see app/Http/Controllers/Cardapio/EscolhaDeCorteController.php:33
* @route '/agenda/{agendamento}/corte'
*/
export const update = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/agenda/{agendamento}/corte',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Cardapio\EscolhaDeCorteController::update
* @see app/Http/Controllers/Cardapio/EscolhaDeCorteController.php:33
* @route '/agenda/{agendamento}/corte'
*/
update.url = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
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

    return update.definition.url
            .replace('{agendamento}', parsedArgs.agendamento.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cardapio\EscolhaDeCorteController::update
* @see app/Http/Controllers/Cardapio/EscolhaDeCorteController.php:33
* @route '/agenda/{agendamento}/corte'
*/
update.put = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\Cardapio\EscolhaDeCorteController::update
* @see app/Http/Controllers/Cardapio/EscolhaDeCorteController.php:33
* @route '/agenda/{agendamento}/corte'
*/
const updateForm = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cardapio\EscolhaDeCorteController::update
* @see app/Http/Controllers/Cardapio/EscolhaDeCorteController.php:33
* @route '/agenda/{agendamento}/corte'
*/
updateForm.put = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const corte = {
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
}

export default corte