import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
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
* @see \App\Http\Controllers\Agenda\AgendaController::store
* @see app/Http/Controllers/Agenda/AgendaController.php:37
* @route '/agenda'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/agenda',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Agenda\AgendaController::store
* @see app/Http/Controllers/Agenda/AgendaController.php:37
* @route '/agenda'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Agenda\AgendaController::store
* @see app/Http/Controllers/Agenda/AgendaController.php:37
* @route '/agenda'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Agenda\AgendaController::store
* @see app/Http/Controllers/Agenda/AgendaController.php:37
* @route '/agenda'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Agenda\AgendaController::store
* @see app/Http/Controllers/Agenda/AgendaController.php:37
* @route '/agenda'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Http\Controllers\Agenda\AgendaController::update
* @see app/Http/Controllers/Agenda/AgendaController.php:46
* @route '/agenda/{agendamento}/situacao'
*/
export const update = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/agenda/{agendamento}/situacao',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Agenda\AgendaController::update
* @see app/Http/Controllers/Agenda/AgendaController.php:46
* @route '/agenda/{agendamento}/situacao'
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
* @see \App\Http\Controllers\Agenda\AgendaController::update
* @see app/Http/Controllers/Agenda/AgendaController.php:46
* @route '/agenda/{agendamento}/situacao'
*/
update.put = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\Agenda\AgendaController::update
* @see app/Http/Controllers/Agenda/AgendaController.php:46
* @route '/agenda/{agendamento}/situacao'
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
* @see \App\Http\Controllers\Agenda\AgendaController::update
* @see app/Http/Controllers/Agenda/AgendaController.php:46
* @route '/agenda/{agendamento}/situacao'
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

const AgendaController = { index, store, update }

export default AgendaController