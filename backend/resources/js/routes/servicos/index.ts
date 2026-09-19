import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Cadastros\ServicoController::index
* @see app/Http/Controllers/Cadastros/ServicoController.php:23
* @route '/servicos'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/servicos',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::index
* @see app/Http/Controllers/Cadastros/ServicoController.php:23
* @route '/servicos'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::index
* @see app/Http/Controllers/Cadastros/ServicoController.php:23
* @route '/servicos'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::index
* @see app/Http/Controllers/Cadastros/ServicoController.php:23
* @route '/servicos'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::index
* @see app/Http/Controllers/Cadastros/ServicoController.php:23
* @route '/servicos'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::index
* @see app/Http/Controllers/Cadastros/ServicoController.php:23
* @route '/servicos'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::index
* @see app/Http/Controllers/Cadastros/ServicoController.php:23
* @route '/servicos'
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
* @see \App\Http\Controllers\Cadastros\ServicoController::create
* @see app/Http/Controllers/Cadastros/ServicoController.php:33
* @route '/servicos/novo'
*/
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/servicos/novo',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::create
* @see app/Http/Controllers/Cadastros/ServicoController.php:33
* @route '/servicos/novo'
*/
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::create
* @see app/Http/Controllers/Cadastros/ServicoController.php:33
* @route '/servicos/novo'
*/
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::create
* @see app/Http/Controllers/Cadastros/ServicoController.php:33
* @route '/servicos/novo'
*/
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::create
* @see app/Http/Controllers/Cadastros/ServicoController.php:33
* @route '/servicos/novo'
*/
const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::create
* @see app/Http/Controllers/Cadastros/ServicoController.php:33
* @route '/servicos/novo'
*/
createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::create
* @see app/Http/Controllers/Cadastros/ServicoController.php:33
* @route '/servicos/novo'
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
* @see \App\Http\Controllers\Cadastros\ServicoController::store
* @see app/Http/Controllers/Cadastros/ServicoController.php:38
* @route '/servicos'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/servicos',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::store
* @see app/Http/Controllers/Cadastros/ServicoController.php:38
* @route '/servicos'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::store
* @see app/Http/Controllers/Cadastros/ServicoController.php:38
* @route '/servicos'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::store
* @see app/Http/Controllers/Cadastros/ServicoController.php:38
* @route '/servicos'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::store
* @see app/Http/Controllers/Cadastros/ServicoController.php:38
* @route '/servicos'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::edit
* @see app/Http/Controllers/Cadastros/ServicoController.php:47
* @route '/servicos/{servico}/editar'
*/
export const edit = (args: { servico: string | { id: string } } | [servico: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/servicos/{servico}/editar',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::edit
* @see app/Http/Controllers/Cadastros/ServicoController.php:47
* @route '/servicos/{servico}/editar'
*/
edit.url = (args: { servico: string | { id: string } } | [servico: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { servico: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { servico: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            servico: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        servico: typeof args.servico === 'object'
        ? args.servico.id
        : args.servico,
    }

    return edit.definition.url
            .replace('{servico}', parsedArgs.servico.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::edit
* @see app/Http/Controllers/Cadastros/ServicoController.php:47
* @route '/servicos/{servico}/editar'
*/
edit.get = (args: { servico: string | { id: string } } | [servico: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::edit
* @see app/Http/Controllers/Cadastros/ServicoController.php:47
* @route '/servicos/{servico}/editar'
*/
edit.head = (args: { servico: string | { id: string } } | [servico: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::edit
* @see app/Http/Controllers/Cadastros/ServicoController.php:47
* @route '/servicos/{servico}/editar'
*/
const editForm = (args: { servico: string | { id: string } } | [servico: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::edit
* @see app/Http/Controllers/Cadastros/ServicoController.php:47
* @route '/servicos/{servico}/editar'
*/
editForm.get = (args: { servico: string | { id: string } } | [servico: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::edit
* @see app/Http/Controllers/Cadastros/ServicoController.php:47
* @route '/servicos/{servico}/editar'
*/
editForm.head = (args: { servico: string | { id: string } } | [servico: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\Cadastros\ServicoController::update
* @see app/Http/Controllers/Cadastros/ServicoController.php:52
* @route '/servicos/{servico}'
*/
export const update = (args: { servico: string | { id: string } } | [servico: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/servicos/{servico}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::update
* @see app/Http/Controllers/Cadastros/ServicoController.php:52
* @route '/servicos/{servico}'
*/
update.url = (args: { servico: string | { id: string } } | [servico: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { servico: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { servico: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            servico: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        servico: typeof args.servico === 'object'
        ? args.servico.id
        : args.servico,
    }

    return update.definition.url
            .replace('{servico}', parsedArgs.servico.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::update
* @see app/Http/Controllers/Cadastros/ServicoController.php:52
* @route '/servicos/{servico}'
*/
update.put = (args: { servico: string | { id: string } } | [servico: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::update
* @see app/Http/Controllers/Cadastros/ServicoController.php:52
* @route '/servicos/{servico}'
*/
const updateForm = (args: { servico: string | { id: string } } | [servico: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\ServicoController::update
* @see app/Http/Controllers/Cadastros/ServicoController.php:52
* @route '/servicos/{servico}'
*/
updateForm.put = (args: { servico: string | { id: string } } | [servico: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const servicos = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
}

export default servicos