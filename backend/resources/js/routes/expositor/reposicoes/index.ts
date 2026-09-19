import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Expositor\ReposicaoController::store
* @see app/Http/Controllers/Expositor/ReposicaoController.php:18
* @route '/expositor/reposicoes'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/expositor/reposicoes',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Expositor\ReposicaoController::store
* @see app/Http/Controllers/Expositor/ReposicaoController.php:18
* @route '/expositor/reposicoes'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Expositor\ReposicaoController::store
* @see app/Http/Controllers/Expositor/ReposicaoController.php:18
* @route '/expositor/reposicoes'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Expositor\ReposicaoController::store
* @see app/Http/Controllers/Expositor/ReposicaoController.php:18
* @route '/expositor/reposicoes'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Expositor\ReposicaoController::store
* @see app/Http/Controllers/Expositor/ReposicaoController.php:18
* @route '/expositor/reposicoes'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

const reposicoes = {
    store: Object.assign(store, store),
}

export default reposicoes