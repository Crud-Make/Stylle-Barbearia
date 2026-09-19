import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Cadastros\ClienteController::index
* @see app/Http/Controllers/Cadastros/ClienteController.php:22
* @route '/clientes'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/clientes',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::index
* @see app/Http/Controllers/Cadastros/ClienteController.php:22
* @route '/clientes'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::index
* @see app/Http/Controllers/Cadastros/ClienteController.php:22
* @route '/clientes'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::index
* @see app/Http/Controllers/Cadastros/ClienteController.php:22
* @route '/clientes'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::index
* @see app/Http/Controllers/Cadastros/ClienteController.php:22
* @route '/clientes'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::index
* @see app/Http/Controllers/Cadastros/ClienteController.php:22
* @route '/clientes'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::index
* @see app/Http/Controllers/Cadastros/ClienteController.php:22
* @route '/clientes'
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
* @see \App\Http\Controllers\Cadastros\ClienteController::create
* @see app/Http/Controllers/Cadastros/ClienteController.php:35
* @route '/clientes/novo'
*/
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/clientes/novo',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::create
* @see app/Http/Controllers/Cadastros/ClienteController.php:35
* @route '/clientes/novo'
*/
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::create
* @see app/Http/Controllers/Cadastros/ClienteController.php:35
* @route '/clientes/novo'
*/
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::create
* @see app/Http/Controllers/Cadastros/ClienteController.php:35
* @route '/clientes/novo'
*/
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::create
* @see app/Http/Controllers/Cadastros/ClienteController.php:35
* @route '/clientes/novo'
*/
const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::create
* @see app/Http/Controllers/Cadastros/ClienteController.php:35
* @route '/clientes/novo'
*/
createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::create
* @see app/Http/Controllers/Cadastros/ClienteController.php:35
* @route '/clientes/novo'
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
* @see \App\Http\Controllers\Cadastros\ClienteController::store
* @see app/Http/Controllers/Cadastros/ClienteController.php:40
* @route '/clientes'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/clientes',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::store
* @see app/Http/Controllers/Cadastros/ClienteController.php:40
* @route '/clientes'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::store
* @see app/Http/Controllers/Cadastros/ClienteController.php:40
* @route '/clientes'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::store
* @see app/Http/Controllers/Cadastros/ClienteController.php:40
* @route '/clientes'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::store
* @see app/Http/Controllers/Cadastros/ClienteController.php:40
* @route '/clientes'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::edit
* @see app/Http/Controllers/Cadastros/ClienteController.php:49
* @route '/clientes/{cliente}/editar'
*/
export const edit = (args: { cliente: string | { id: string } } | [cliente: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/clientes/{cliente}/editar',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::edit
* @see app/Http/Controllers/Cadastros/ClienteController.php:49
* @route '/clientes/{cliente}/editar'
*/
edit.url = (args: { cliente: string | { id: string } } | [cliente: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { cliente: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { cliente: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            cliente: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        cliente: typeof args.cliente === 'object'
        ? args.cliente.id
        : args.cliente,
    }

    return edit.definition.url
            .replace('{cliente}', parsedArgs.cliente.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::edit
* @see app/Http/Controllers/Cadastros/ClienteController.php:49
* @route '/clientes/{cliente}/editar'
*/
edit.get = (args: { cliente: string | { id: string } } | [cliente: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::edit
* @see app/Http/Controllers/Cadastros/ClienteController.php:49
* @route '/clientes/{cliente}/editar'
*/
edit.head = (args: { cliente: string | { id: string } } | [cliente: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::edit
* @see app/Http/Controllers/Cadastros/ClienteController.php:49
* @route '/clientes/{cliente}/editar'
*/
const editForm = (args: { cliente: string | { id: string } } | [cliente: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::edit
* @see app/Http/Controllers/Cadastros/ClienteController.php:49
* @route '/clientes/{cliente}/editar'
*/
editForm.get = (args: { cliente: string | { id: string } } | [cliente: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::edit
* @see app/Http/Controllers/Cadastros/ClienteController.php:49
* @route '/clientes/{cliente}/editar'
*/
editForm.head = (args: { cliente: string | { id: string } } | [cliente: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\Cadastros\ClienteController::update
* @see app/Http/Controllers/Cadastros/ClienteController.php:54
* @route '/clientes/{cliente}'
*/
export const update = (args: { cliente: string | { id: string } } | [cliente: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/clientes/{cliente}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::update
* @see app/Http/Controllers/Cadastros/ClienteController.php:54
* @route '/clientes/{cliente}'
*/
update.url = (args: { cliente: string | { id: string } } | [cliente: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { cliente: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { cliente: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            cliente: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        cliente: typeof args.cliente === 'object'
        ? args.cliente.id
        : args.cliente,
    }

    return update.definition.url
            .replace('{cliente}', parsedArgs.cliente.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::update
* @see app/Http/Controllers/Cadastros/ClienteController.php:54
* @route '/clientes/{cliente}'
*/
update.put = (args: { cliente: string | { id: string } } | [cliente: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::update
* @see app/Http/Controllers/Cadastros/ClienteController.php:54
* @route '/clientes/{cliente}'
*/
const updateForm = (args: { cliente: string | { id: string } } | [cliente: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\ClienteController::update
* @see app/Http/Controllers/Cadastros/ClienteController.php:54
* @route '/clientes/{cliente}'
*/
updateForm.put = (args: { cliente: string | { id: string } } | [cliente: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const clientes = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
}

export default clientes