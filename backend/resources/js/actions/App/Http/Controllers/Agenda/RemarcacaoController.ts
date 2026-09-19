import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Agenda\RemarcacaoController::update
* @see app/Http/Controllers/Agenda/RemarcacaoController.php:20
* @route '/agenda/{agendamento}/horario'
*/
export const update = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/agenda/{agendamento}/horario',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Agenda\RemarcacaoController::update
* @see app/Http/Controllers/Agenda/RemarcacaoController.php:20
* @route '/agenda/{agendamento}/horario'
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
* @see \App\Http\Controllers\Agenda\RemarcacaoController::update
* @see app/Http/Controllers/Agenda/RemarcacaoController.php:20
* @route '/agenda/{agendamento}/horario'
*/
update.put = (args: { agendamento: string | { id: string } } | [agendamento: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\Agenda\RemarcacaoController::update
* @see app/Http/Controllers/Agenda/RemarcacaoController.php:20
* @route '/agenda/{agendamento}/horario'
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
* @see \App\Http\Controllers\Agenda\RemarcacaoController::update
* @see app/Http/Controllers/Agenda/RemarcacaoController.php:20
* @route '/agenda/{agendamento}/horario'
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

const RemarcacaoController = { update }

export default RemarcacaoController