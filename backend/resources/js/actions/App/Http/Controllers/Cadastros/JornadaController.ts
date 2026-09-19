import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Cadastros\JornadaController::update
* @see app/Http/Controllers/Cadastros/JornadaController.php:19
* @route '/equipe/{profissional}/jornada'
*/
export const update = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/equipe/{profissional}/jornada',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Cadastros\JornadaController::update
* @see app/Http/Controllers/Cadastros/JornadaController.php:19
* @route '/equipe/{profissional}/jornada'
*/
update.url = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { profissional: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { profissional: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            profissional: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        profissional: typeof args.profissional === 'object'
        ? args.profissional.id
        : args.profissional,
    }

    return update.definition.url
            .replace('{profissional}', parsedArgs.profissional.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\JornadaController::update
* @see app/Http/Controllers/Cadastros/JornadaController.php:19
* @route '/equipe/{profissional}/jornada'
*/
update.put = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\Cadastros\JornadaController::update
* @see app/Http/Controllers/Cadastros/JornadaController.php:19
* @route '/equipe/{profissional}/jornada'
*/
const updateForm = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\JornadaController::update
* @see app/Http/Controllers/Cadastros/JornadaController.php:19
* @route '/equipe/{profissional}/jornada'
*/
updateForm.put = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const JornadaController = { update }

export default JornadaController