import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::index
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:24
* @route '/equipe'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/equipe',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::index
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:24
* @route '/equipe'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::index
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:24
* @route '/equipe'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::index
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:24
* @route '/equipe'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::index
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:24
* @route '/equipe'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::index
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:24
* @route '/equipe'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::index
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:24
* @route '/equipe'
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
* @see \App\Http\Controllers\Cadastros\ProfissionalController::create
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:37
* @route '/equipe/novo'
*/
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/equipe/novo',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::create
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:37
* @route '/equipe/novo'
*/
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::create
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:37
* @route '/equipe/novo'
*/
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::create
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:37
* @route '/equipe/novo'
*/
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::create
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:37
* @route '/equipe/novo'
*/
const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::create
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:37
* @route '/equipe/novo'
*/
createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::create
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:37
* @route '/equipe/novo'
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
* @see \App\Http\Controllers\Cadastros\ProfissionalController::store
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:42
* @route '/equipe'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/equipe',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::store
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:42
* @route '/equipe'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::store
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:42
* @route '/equipe'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::store
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:42
* @route '/equipe'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::store
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:42
* @route '/equipe'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::edit
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:51
* @route '/equipe/{profissional}/editar'
*/
export const edit = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/equipe/{profissional}/editar',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::edit
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:51
* @route '/equipe/{profissional}/editar'
*/
edit.url = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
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

    return edit.definition.url
            .replace('{profissional}', parsedArgs.profissional.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::edit
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:51
* @route '/equipe/{profissional}/editar'
*/
edit.get = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::edit
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:51
* @route '/equipe/{profissional}/editar'
*/
edit.head = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::edit
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:51
* @route '/equipe/{profissional}/editar'
*/
const editForm = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::edit
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:51
* @route '/equipe/{profissional}/editar'
*/
editForm.get = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::edit
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:51
* @route '/equipe/{profissional}/editar'
*/
editForm.head = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\Cadastros\ProfissionalController::update
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:59
* @route '/equipe/{profissional}'
*/
export const update = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/equipe/{profissional}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::update
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:59
* @route '/equipe/{profissional}'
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
* @see \App\Http\Controllers\Cadastros\ProfissionalController::update
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:59
* @route '/equipe/{profissional}'
*/
update.put = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\Cadastros\ProfissionalController::update
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:59
* @route '/equipe/{profissional}'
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
* @see \App\Http\Controllers\Cadastros\ProfissionalController::update
* @see app/Http/Controllers/Cadastros/ProfissionalController.php:59
* @route '/equipe/{profissional}'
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

/**
* @see \App\Http\Controllers\Cadastros\JornadaController::jornada
* @see app/Http/Controllers/Cadastros/JornadaController.php:19
* @route '/equipe/{profissional}/jornada'
*/
export const jornada = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: jornada.url(args, options),
    method: 'put',
})

jornada.definition = {
    methods: ["put"],
    url: '/equipe/{profissional}/jornada',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Cadastros\JornadaController::jornada
* @see app/Http/Controllers/Cadastros/JornadaController.php:19
* @route '/equipe/{profissional}/jornada'
*/
jornada.url = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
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

    return jornada.definition.url
            .replace('{profissional}', parsedArgs.profissional.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\JornadaController::jornada
* @see app/Http/Controllers/Cadastros/JornadaController.php:19
* @route '/equipe/{profissional}/jornada'
*/
jornada.put = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: jornada.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\Cadastros\JornadaController::jornada
* @see app/Http/Controllers/Cadastros/JornadaController.php:19
* @route '/equipe/{profissional}/jornada'
*/
const jornadaForm = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: jornada.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\JornadaController::jornada
* @see app/Http/Controllers/Cadastros/JornadaController.php:19
* @route '/equipe/{profissional}/jornada'
*/
jornadaForm.put = (args: { profissional: string | { id: string } } | [profissional: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: jornada.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

jornada.form = jornadaForm

const profissionais = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    jornada: Object.assign(jornada, jornada),
}

export default profissionais