import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::index
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:14
 * @route '/admin/logs'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/logs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::index
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:14
 * @route '/admin/logs'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::index
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:14
 * @route '/admin/logs'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::index
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:14
 * @route '/admin/logs'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\ExceptionLogController::index
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:14
 * @route '/admin/logs'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\ExceptionLogController::index
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:14
 * @route '/admin/logs'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\ExceptionLogController::index
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:14
 * @route '/admin/logs'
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
* @see \App\Http\Controllers\Admin\ExceptionLogController::show
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:34
 * @route '/admin/logs/{log}'
 */
export const show = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/logs/{log}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::show
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:34
 * @route '/admin/logs/{log}'
 */
show.url = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { log: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { log: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    log: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        log: typeof args.log === 'object'
                ? args.log.id
                : args.log,
                }

    return show.definition.url
            .replace('{log}', parsedArgs.log.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::show
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:34
 * @route '/admin/logs/{log}'
 */
show.get = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::show
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:34
 * @route '/admin/logs/{log}'
 */
show.head = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\ExceptionLogController::show
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:34
 * @route '/admin/logs/{log}'
 */
    const showForm = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\ExceptionLogController::show
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:34
 * @route '/admin/logs/{log}'
 */
        showForm.get = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\ExceptionLogController::show
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:34
 * @route '/admin/logs/{log}'
 */
        showForm.head = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::resolve
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:39
 * @route '/admin/logs/{log}/resolve'
 */
export const resolve = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resolve.url(args, options),
    method: 'post',
})

resolve.definition = {
    methods: ["post"],
    url: '/admin/logs/{log}/resolve',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::resolve
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:39
 * @route '/admin/logs/{log}/resolve'
 */
resolve.url = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { log: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { log: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    log: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        log: typeof args.log === 'object'
                ? args.log.id
                : args.log,
                }

    return resolve.definition.url
            .replace('{log}', parsedArgs.log.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::resolve
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:39
 * @route '/admin/logs/{log}/resolve'
 */
resolve.post = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resolve.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\ExceptionLogController::resolve
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:39
 * @route '/admin/logs/{log}/resolve'
 */
    const resolveForm = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: resolve.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ExceptionLogController::resolve
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:39
 * @route '/admin/logs/{log}/resolve'
 */
        resolveForm.post = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: resolve.url(args, options),
            method: 'post',
        })
    
    resolve.form = resolveForm
/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::reopen
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:46
 * @route '/admin/logs/{log}/reopen'
 */
export const reopen = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reopen.url(args, options),
    method: 'post',
})

reopen.definition = {
    methods: ["post"],
    url: '/admin/logs/{log}/reopen',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::reopen
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:46
 * @route '/admin/logs/{log}/reopen'
 */
reopen.url = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { log: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { log: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    log: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        log: typeof args.log === 'object'
                ? args.log.id
                : args.log,
                }

    return reopen.definition.url
            .replace('{log}', parsedArgs.log.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::reopen
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:46
 * @route '/admin/logs/{log}/reopen'
 */
reopen.post = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reopen.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\ExceptionLogController::reopen
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:46
 * @route '/admin/logs/{log}/reopen'
 */
    const reopenForm = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: reopen.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ExceptionLogController::reopen
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:46
 * @route '/admin/logs/{log}/reopen'
 */
        reopenForm.post = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: reopen.url(args, options),
            method: 'post',
        })
    
    reopen.form = reopenForm
/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::destroy
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:53
 * @route '/admin/logs/{log}'
 */
export const destroy = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/admin/logs/{log}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::destroy
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:53
 * @route '/admin/logs/{log}'
 */
destroy.url = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { log: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { log: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    log: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        log: typeof args.log === 'object'
                ? args.log.id
                : args.log,
                }

    return destroy.definition.url
            .replace('{log}', parsedArgs.log.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::destroy
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:53
 * @route '/admin/logs/{log}'
 */
destroy.delete = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\ExceptionLogController::destroy
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:53
 * @route '/admin/logs/{log}'
 */
    const destroyForm = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ExceptionLogController::destroy
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:53
 * @route '/admin/logs/{log}'
 */
        destroyForm.delete = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::destroyResolved
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:60
 * @route '/admin/logs'
 */
export const destroyResolved = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyResolved.url(options),
    method: 'delete',
})

destroyResolved.definition = {
    methods: ["delete"],
    url: '/admin/logs',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::destroyResolved
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:60
 * @route '/admin/logs'
 */
destroyResolved.url = (options?: RouteQueryOptions) => {
    return destroyResolved.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ExceptionLogController::destroyResolved
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:60
 * @route '/admin/logs'
 */
destroyResolved.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyResolved.url(options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\ExceptionLogController::destroyResolved
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:60
 * @route '/admin/logs'
 */
    const destroyResolvedForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyResolved.url({
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ExceptionLogController::destroyResolved
 * @see app/Http/Controllers/Admin/ExceptionLogController.php:60
 * @route '/admin/logs'
 */
        destroyResolvedForm.delete = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyResolved.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyResolved.form = destroyResolvedForm
const logs = {
    index: Object.assign(index, index),
show: Object.assign(show, show),
resolve: Object.assign(resolve, resolve),
reopen: Object.assign(reopen, reopen),
destroy: Object.assign(destroy, destroy),
destroyResolved: Object.assign(destroyResolved, destroyResolved),
}

export default logs