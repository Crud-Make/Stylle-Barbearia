import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
import estoque from './estoque'
/**
* @see \App\Http\Controllers\Loja\LojaController::index
* @see app/Http/Controllers/Loja/LojaController.php:23
* @route '/loja'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/loja',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Loja\LojaController::index
* @see app/Http/Controllers/Loja/LojaController.php:23
* @route '/loja'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Loja\LojaController::index
* @see app/Http/Controllers/Loja/LojaController.php:23
* @route '/loja'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::index
* @see app/Http/Controllers/Loja/LojaController.php:23
* @route '/loja'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::index
* @see app/Http/Controllers/Loja/LojaController.php:23
* @route '/loja'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::index
* @see app/Http/Controllers/Loja/LojaController.php:23
* @route '/loja'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::index
* @see app/Http/Controllers/Loja/LojaController.php:23
* @route '/loja'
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
* @see \App\Http\Controllers\Loja\LojaController::create
* @see app/Http/Controllers/Loja/LojaController.php:32
* @route '/loja/novo'
*/
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/loja/novo',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Loja\LojaController::create
* @see app/Http/Controllers/Loja/LojaController.php:32
* @route '/loja/novo'
*/
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Loja\LojaController::create
* @see app/Http/Controllers/Loja/LojaController.php:32
* @route '/loja/novo'
*/
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::create
* @see app/Http/Controllers/Loja/LojaController.php:32
* @route '/loja/novo'
*/
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::create
* @see app/Http/Controllers/Loja/LojaController.php:32
* @route '/loja/novo'
*/
const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::create
* @see app/Http/Controllers/Loja/LojaController.php:32
* @route '/loja/novo'
*/
createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::create
* @see app/Http/Controllers/Loja/LojaController.php:32
* @route '/loja/novo'
*/
createForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

create.form = createForm

/**
* @see \App\Http\Controllers\Loja\LojaController::store
* @see app/Http/Controllers/Loja/LojaController.php:37
* @route '/loja'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/loja',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Loja\LojaController::store
* @see app/Http/Controllers/Loja/LojaController.php:37
* @route '/loja'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Loja\LojaController::store
* @see app/Http/Controllers/Loja/LojaController.php:37
* @route '/loja'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::store
* @see app/Http/Controllers/Loja/LojaController.php:37
* @route '/loja'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::store
* @see app/Http/Controllers/Loja/LojaController.php:37
* @route '/loja'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Http\Controllers\Loja\LojaController::edit
* @see app/Http/Controllers/Loja/LojaController.php:46
* @route '/loja/{produto}/editar'
*/
export const edit = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/loja/{produto}/editar',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Loja\LojaController::edit
* @see app/Http/Controllers/Loja/LojaController.php:46
* @route '/loja/{produto}/editar'
*/
edit.url = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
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

    return edit.definition.url
            .replace('{produto}', parsedArgs.produto.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Loja\LojaController::edit
* @see app/Http/Controllers/Loja/LojaController.php:46
* @route '/loja/{produto}/editar'
*/
edit.get = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::edit
* @see app/Http/Controllers/Loja/LojaController.php:46
* @route '/loja/{produto}/editar'
*/
edit.head = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::edit
* @see app/Http/Controllers/Loja/LojaController.php:46
* @route '/loja/{produto}/editar'
*/
const editForm = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::edit
* @see app/Http/Controllers/Loja/LojaController.php:46
* @route '/loja/{produto}/editar'
*/
editForm.get = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::edit
* @see app/Http/Controllers/Loja/LojaController.php:46
* @route '/loja/{produto}/editar'
*/
editForm.head = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\Loja\LojaController::update
* @see app/Http/Controllers/Loja/LojaController.php:51
* @route '/loja/{produto}'
*/
export const update = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/loja/{produto}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Loja\LojaController::update
* @see app/Http/Controllers/Loja/LojaController.php:51
* @route '/loja/{produto}'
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
* @see \App\Http\Controllers\Loja\LojaController::update
* @see app/Http/Controllers/Loja/LojaController.php:51
* @route '/loja/{produto}'
*/
update.put = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::update
* @see app/Http/Controllers/Loja/LojaController.php:51
* @route '/loja/{produto}'
*/
const updateForm = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Loja\LojaController::update
* @see app/Http/Controllers/Loja/LojaController.php:51
* @route '/loja/{produto}'
*/
updateForm.put = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const loja = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    estoque: Object.assign(estoque, estoque),
}

export default loja