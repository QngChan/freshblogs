import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\SessionManagementController::index
 * @see app/Http/Controllers/SessionManagementController.php:13
 * @route '/account/sessions'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/account/sessions',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\SessionManagementController::index
 * @see app/Http/Controllers/SessionManagementController.php:13
 * @route '/account/sessions'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\SessionManagementController::index
 * @see app/Http/Controllers/SessionManagementController.php:13
 * @route '/account/sessions'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\SessionManagementController::index
 * @see app/Http/Controllers/SessionManagementController.php:13
 * @route '/account/sessions'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\SessionManagementController::index
 * @see app/Http/Controllers/SessionManagementController.php:13
 * @route '/account/sessions'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\SessionManagementController::index
 * @see app/Http/Controllers/SessionManagementController.php:13
 * @route '/account/sessions'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\SessionManagementController::index
 * @see app/Http/Controllers/SessionManagementController.php:13
 * @route '/account/sessions'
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
* @see \App\Http\Controllers\SessionManagementController::destroyOthers
 * @see app/Http/Controllers/SessionManagementController.php:34
 * @route '/account/sessions'
 */
export const destroyOthers = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyOthers.url(options),
    method: 'delete',
})

destroyOthers.definition = {
    methods: ["delete"],
    url: '/account/sessions',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\SessionManagementController::destroyOthers
 * @see app/Http/Controllers/SessionManagementController.php:34
 * @route '/account/sessions'
 */
destroyOthers.url = (options?: RouteQueryOptions) => {
    return destroyOthers.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\SessionManagementController::destroyOthers
 * @see app/Http/Controllers/SessionManagementController.php:34
 * @route '/account/sessions'
 */
destroyOthers.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyOthers.url(options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\SessionManagementController::destroyOthers
 * @see app/Http/Controllers/SessionManagementController.php:34
 * @route '/account/sessions'
 */
    const destroyOthersForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyOthers.url({
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\SessionManagementController::destroyOthers
 * @see app/Http/Controllers/SessionManagementController.php:34
 * @route '/account/sessions'
 */
        destroyOthersForm.delete = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyOthers.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyOthers.form = destroyOthersForm
/**
* @see \App\Http\Controllers\SessionManagementController::destroy
 * @see app/Http/Controllers/SessionManagementController.php:25
 * @route '/account/sessions/{sessionId}'
 */
export const destroy = (args: { sessionId: string | number } | [sessionId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/account/sessions/{sessionId}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\SessionManagementController::destroy
 * @see app/Http/Controllers/SessionManagementController.php:25
 * @route '/account/sessions/{sessionId}'
 */
destroy.url = (args: { sessionId: string | number } | [sessionId: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { sessionId: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    sessionId: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        sessionId: args.sessionId,
                }

    return destroy.definition.url
            .replace('{sessionId}', parsedArgs.sessionId.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\SessionManagementController::destroy
 * @see app/Http/Controllers/SessionManagementController.php:25
 * @route '/account/sessions/{sessionId}'
 */
destroy.delete = (args: { sessionId: string | number } | [sessionId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\SessionManagementController::destroy
 * @see app/Http/Controllers/SessionManagementController.php:25
 * @route '/account/sessions/{sessionId}'
 */
    const destroyForm = (args: { sessionId: string | number } | [sessionId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\SessionManagementController::destroy
 * @see app/Http/Controllers/SessionManagementController.php:25
 * @route '/account/sessions/{sessionId}'
 */
        destroyForm.delete = (args: { sessionId: string | number } | [sessionId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const SessionManagementController = { index, destroyOthers, destroy }

export default SessionManagementController