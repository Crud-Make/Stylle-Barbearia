import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Expositor\PrecoController::update
* @see app/Http/Controllers/Expositor/PrecoController.php:20
* @route '/expositor/{produto}/preco'
*/
export const update = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/expositor/{produto}/preco',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Expositor\PrecoController::update
* @see app/Http/Controllers/Expositor/PrecoController.php:20
* @route '/expositor/{produto}/preco'
*/
update.url = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { produto: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { produto: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            produto: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        produto: typeof args.produto === 'object'
        ? args.produto.id
        : args.produto,
    }

    return update.definition.url
            .replace('{produto}', parsedArgs.produto.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Expositor\PrecoController::update
* @see app/Http/Controllers/Expositor/PrecoController.php:20
* @route '/expositor/{produto}/preco'
*/
update.patch = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

/**
* @see \App\Http\Controllers\Expositor\PrecoController::update
* @see app/Http/Controllers/Expositor/PrecoController.php:20
* @route '/expositor/{produto}/preco'
*/
const updateForm = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Expositor\PrecoController::update
* @see app/Http/Controllers/Expositor/PrecoController.php:20
* @route '/expositor/{produto}/preco'
*/
updateForm.patch = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const precos = {
    update: Object.assign(update, update),
}

export default precos