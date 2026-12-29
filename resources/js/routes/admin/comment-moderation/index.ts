import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\CommentManagementController::review
 * @see app/Http/Controllers/Admin/CommentManagementController.php:57
 * @route '/admin/comment-moderation/{attempt}/review'
 */
export const review = (args: { attempt: number | { id: number } } | [attempt: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: review.url(args, options),
    method: 'post',
})

review.definition = {
    methods: ["post"],
    url: '/admin/comment-moderation/{attempt}/review',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::review
 * @see app/Http/Controllers/Admin/CommentManagementController.php:57
 * @route '/admin/comment-moderation/{attempt}/review'
 */
review.url = (args: { attempt: number | { id: number } } | [attempt: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return review.definition.url
            .replace('{attempt}', parsedArgs.attempt.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::review
 * @see app/Http/Controllers/Admin/CommentManagementController.php:57
 * @route '/admin/comment-moderation/{attempt}/review'
 */
review.post = (args: { attempt: number | { id: number } } | [attempt: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: review.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\CommentManagementController::review
 * @see app/Http/Controllers/Admin/CommentManagementController.php:57
 * @route '/admin/comment-moderation/{attempt}/review'
 */
    const reviewForm = (args: { attempt: number | { id: number } } | [attempt: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: review.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\CommentManagementController::review
 * @see app/Http/Controllers/Admin/CommentManagementController.php:57
 * @route '/admin/comment-moderation/{attempt}/review'
 */
        reviewForm.post = (args: { attempt: number | { id: number } } | [attempt: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: review.url(args, options),
            method: 'post',
        })
    
    review.form = reviewForm
const commentModeration = {
    review: Object.assign(review, review),
}

export default commentModeration