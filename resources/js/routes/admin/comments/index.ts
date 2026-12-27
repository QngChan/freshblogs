import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\CommentManagementController::index
 * @see app/Http/Controllers/Admin/CommentManagementController.php:18
 * @route '/admin/comments'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/comments',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::index
 * @see app/Http/Controllers/Admin/CommentManagementController.php:18
 * @route '/admin/comments'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::index
 * @see app/Http/Controllers/Admin/CommentManagementController.php:18
 * @route '/admin/comments'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\CommentManagementController::index
 * @see app/Http/Controllers/Admin/CommentManagementController.php:18
 * @route '/admin/comments'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\CommentManagementController::index
 * @see app/Http/Controllers/Admin/CommentManagementController.php:18
 * @route '/admin/comments'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\CommentManagementController::index
 * @see app/Http/Controllers/Admin/CommentManagementController.php:18
 * @route '/admin/comments'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\CommentManagementController::index
 * @see app/Http/Controllers/Admin/CommentManagementController.php:18
 * @route '/admin/comments'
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
* @see \App\Http\Controllers\Admin\CommentManagementController::blocked
 * @see app/Http/Controllers/Admin/CommentManagementController.php:43
 * @route '/admin/comments/blocked'
 */
export const blocked = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: blocked.url(options),
    method: 'get',
})

blocked.definition = {
    methods: ["get","head"],
    url: '/admin/comments/blocked',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::blocked
 * @see app/Http/Controllers/Admin/CommentManagementController.php:43
 * @route '/admin/comments/blocked'
 */
blocked.url = (options?: RouteQueryOptions) => {
    return blocked.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::blocked
 * @see app/Http/Controllers/Admin/CommentManagementController.php:43
 * @route '/admin/comments/blocked'
 */
blocked.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: blocked.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\CommentManagementController::blocked
 * @see app/Http/Controllers/Admin/CommentManagementController.php:43
 * @route '/admin/comments/blocked'
 */
blocked.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: blocked.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\CommentManagementController::blocked
 * @see app/Http/Controllers/Admin/CommentManagementController.php:43
 * @route '/admin/comments/blocked'
 */
    const blockedForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: blocked.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\CommentManagementController::blocked
 * @see app/Http/Controllers/Admin/CommentManagementController.php:43
 * @route '/admin/comments/blocked'
 */
        blockedForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: blocked.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\CommentManagementController::blocked
 * @see app/Http/Controllers/Admin/CommentManagementController.php:43
 * @route '/admin/comments/blocked'
 */
        blockedForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: blocked.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    blocked.form = blockedForm
/**
* @see \App\Http\Controllers\Admin\CommentManagementController::visibility
 * @see app/Http/Controllers/Admin/CommentManagementController.php:89
 * @route '/admin/comments/{comment}/visibility'
 */
export const visibility = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: visibility.url(args, options),
    method: 'post',
})

visibility.definition = {
    methods: ["post"],
    url: '/admin/comments/{comment}/visibility',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::visibility
 * @see app/Http/Controllers/Admin/CommentManagementController.php:89
 * @route '/admin/comments/{comment}/visibility'
 */
visibility.url = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { comment: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { comment: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    comment: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        comment: typeof args.comment === 'object'
                ? args.comment.id
                : args.comment,
                }

    return visibility.definition.url
            .replace('{comment}', parsedArgs.comment.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::visibility
 * @see app/Http/Controllers/Admin/CommentManagementController.php:89
 * @route '/admin/comments/{comment}/visibility'
 */
visibility.post = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: visibility.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\CommentManagementController::visibility
 * @see app/Http/Controllers/Admin/CommentManagementController.php:89
 * @route '/admin/comments/{comment}/visibility'
 */
    const visibilityForm = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: visibility.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\CommentManagementController::visibility
 * @see app/Http/Controllers/Admin/CommentManagementController.php:89
 * @route '/admin/comments/{comment}/visibility'
 */
        visibilityForm.post = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: visibility.url(args, options),
            method: 'post',
        })
    
    visibility.form = visibilityForm
/**
* @see \App\Http\Controllers\Admin\CommentManagementController::update
 * @see app/Http/Controllers/Admin/CommentManagementController.php:64
 * @route '/admin/comments/{comment}'
 */
export const update = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/admin/comments/{comment}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::update
 * @see app/Http/Controllers/Admin/CommentManagementController.php:64
 * @route '/admin/comments/{comment}'
 */
update.url = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { comment: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { comment: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    comment: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        comment: typeof args.comment === 'object'
                ? args.comment.id
                : args.comment,
                }

    return update.definition.url
            .replace('{comment}', parsedArgs.comment.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::update
 * @see app/Http/Controllers/Admin/CommentManagementController.php:64
 * @route '/admin/comments/{comment}'
 */
update.put = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Admin\CommentManagementController::update
 * @see app/Http/Controllers/Admin/CommentManagementController.php:64
 * @route '/admin/comments/{comment}'
 */
    const updateForm = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\CommentManagementController::update
 * @see app/Http/Controllers/Admin/CommentManagementController.php:64
 * @route '/admin/comments/{comment}'
 */
        updateForm.put = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Http\Controllers\Admin\CommentManagementController::destroy
 * @see app/Http/Controllers/Admin/CommentManagementController.php:103
 * @route '/admin/comments/{comment}'
 */
export const destroy = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/admin/comments/{comment}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::destroy
 * @see app/Http/Controllers/Admin/CommentManagementController.php:103
 * @route '/admin/comments/{comment}'
 */
destroy.url = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { comment: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { comment: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    comment: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        comment: typeof args.comment === 'object'
                ? args.comment.id
                : args.comment,
                }

    return destroy.definition.url
            .replace('{comment}', parsedArgs.comment.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::destroy
 * @see app/Http/Controllers/Admin/CommentManagementController.php:103
 * @route '/admin/comments/{comment}'
 */
destroy.delete = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\CommentManagementController::destroy
 * @see app/Http/Controllers/Admin/CommentManagementController.php:103
 * @route '/admin/comments/{comment}'
 */
    const destroyForm = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\CommentManagementController::destroy
 * @see app/Http/Controllers/Admin/CommentManagementController.php:103
 * @route '/admin/comments/{comment}'
 */
        destroyForm.delete = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const comments = {
    index: Object.assign(index, index),
blocked: Object.assign(blocked, blocked),
visibility: Object.assign(visibility, visibility),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
}

export default comments