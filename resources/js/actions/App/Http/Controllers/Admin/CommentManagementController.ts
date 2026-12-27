import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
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
* @see \App\Http\Controllers\Admin\CommentManagementController::toggleVisibility
 * @see app/Http/Controllers/Admin/CommentManagementController.php:89
 * @route '/admin/comments/{comment}/visibility'
 */
export const toggleVisibility = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggleVisibility.url(args, options),
    method: 'post',
})

toggleVisibility.definition = {
    methods: ["post"],
    url: '/admin/comments/{comment}/visibility',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::toggleVisibility
 * @see app/Http/Controllers/Admin/CommentManagementController.php:89
 * @route '/admin/comments/{comment}/visibility'
 */
toggleVisibility.url = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return toggleVisibility.definition.url
            .replace('{comment}', parsedArgs.comment.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::toggleVisibility
 * @see app/Http/Controllers/Admin/CommentManagementController.php:89
 * @route '/admin/comments/{comment}/visibility'
 */
toggleVisibility.post = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggleVisibility.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\CommentManagementController::toggleVisibility
 * @see app/Http/Controllers/Admin/CommentManagementController.php:89
 * @route '/admin/comments/{comment}/visibility'
 */
    const toggleVisibilityForm = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: toggleVisibility.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\CommentManagementController::toggleVisibility
 * @see app/Http/Controllers/Admin/CommentManagementController.php:89
 * @route '/admin/comments/{comment}/visibility'
 */
        toggleVisibilityForm.post = (args: { comment: number | { id: number } } | [comment: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: toggleVisibility.url(args, options),
            method: 'post',
        })
    
    toggleVisibility.form = toggleVisibilityForm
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
/**
* @see \App\Http\Controllers\Admin\CommentManagementController::reviewBlocked
 * @see app/Http/Controllers/Admin/CommentManagementController.php:57
 * @route '/admin/comment-moderation/{attempt}/review'
 */
export const reviewBlocked = (args: { attempt: number | { id: number } } | [attempt: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reviewBlocked.url(args, options),
    method: 'post',
})

reviewBlocked.definition = {
    methods: ["post"],
    url: '/admin/comment-moderation/{attempt}/review',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::reviewBlocked
 * @see app/Http/Controllers/Admin/CommentManagementController.php:57
 * @route '/admin/comment-moderation/{attempt}/review'
 */
reviewBlocked.url = (args: { attempt: number | { id: number } } | [attempt: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { attempt: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { attempt: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    attempt: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        attempt: typeof args.attempt === 'object'
                ? args.attempt.id
                : args.attempt,
                }

    return reviewBlocked.definition.url
            .replace('{attempt}', parsedArgs.attempt.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::reviewBlocked
 * @see app/Http/Controllers/Admin/CommentManagementController.php:57
 * @route '/admin/comment-moderation/{attempt}/review'
 */
reviewBlocked.post = (args: { attempt: number | { id: number } } | [attempt: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reviewBlocked.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\CommentManagementController::reviewBlocked
 * @see app/Http/Controllers/Admin/CommentManagementController.php:57
 * @route '/admin/comment-moderation/{attempt}/review'
 */
    const reviewBlockedForm = (args: { attempt: number | { id: number } } | [attempt: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: reviewBlocked.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\CommentManagementController::reviewBlocked
 * @see app/Http/Controllers/Admin/CommentManagementController.php:57
 * @route '/admin/comment-moderation/{attempt}/review'
 */
        reviewBlockedForm.post = (args: { attempt: number | { id: number } } | [attempt: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: reviewBlocked.url(args, options),
            method: 'post',
        })
    
    reviewBlocked.form = reviewBlockedForm
/**
* @see \App\Http\Controllers\Admin\CommentManagementController::resolveReport
 * @see app/Http/Controllers/Admin/CommentManagementController.php:96
 * @route '/admin/comment-reports/{report}/resolve'
 */
export const resolveReport = (args: { report: number | { id: number } } | [report: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resolveReport.url(args, options),
    method: 'post',
})

resolveReport.definition = {
    methods: ["post"],
    url: '/admin/comment-reports/{report}/resolve',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::resolveReport
 * @see app/Http/Controllers/Admin/CommentManagementController.php:96
 * @route '/admin/comment-reports/{report}/resolve'
 */
resolveReport.url = (args: { report: number | { id: number } } | [report: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { report: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { report: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    report: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        report: typeof args.report === 'object'
                ? args.report.id
                : args.report,
                }

    return resolveReport.definition.url
            .replace('{report}', parsedArgs.report.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::resolveReport
 * @see app/Http/Controllers/Admin/CommentManagementController.php:96
 * @route '/admin/comment-reports/{report}/resolve'
 */
resolveReport.post = (args: { report: number | { id: number } } | [report: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resolveReport.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\CommentManagementController::resolveReport
 * @see app/Http/Controllers/Admin/CommentManagementController.php:96
 * @route '/admin/comment-reports/{report}/resolve'
 */
    const resolveReportForm = (args: { report: number | { id: number } } | [report: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: resolveReport.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\CommentManagementController::resolveReport
 * @see app/Http/Controllers/Admin/CommentManagementController.php:96
 * @route '/admin/comment-reports/{report}/resolve'
 */
        resolveReportForm.post = (args: { report: number | { id: number } } | [report: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: resolveReport.url(args, options),
            method: 'post',
        })
    
    resolveReport.form = resolveReportForm
const CommentManagementController = { index, blocked, toggleVisibility, update, destroy, reviewBlocked, resolveReport }

export default CommentManagementController