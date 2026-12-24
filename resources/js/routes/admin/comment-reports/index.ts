import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\CommentManagementController::resolve
 * @see app/Http/Controllers/Admin/CommentManagementController.php:89
 * @route '/admin/comment-reports/{report}/resolve'
 */
export const resolve = (args: { report: number | { id: number } } | [report: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resolve.url(args, options),
    method: 'post',
})

resolve.definition = {
    methods: ["post"],
    url: '/admin/comment-reports/{report}/resolve',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::resolve
 * @see app/Http/Controllers/Admin/CommentManagementController.php:89
 * @route '/admin/comment-reports/{report}/resolve'
 */
resolve.url = (args: { report: number | { id: number } } | [report: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return resolve.definition.url
            .replace('{report}', parsedArgs.report.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CommentManagementController::resolve
 * @see app/Http/Controllers/Admin/CommentManagementController.php:89
 * @route '/admin/comment-reports/{report}/resolve'
 */
resolve.post = (args: { report: number | { id: number } } | [report: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resolve.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\CommentManagementController::resolve
 * @see app/Http/Controllers/Admin/CommentManagementController.php:89
 * @route '/admin/comment-reports/{report}/resolve'
 */
    const resolveForm = (args: { report: number | { id: number } } | [report: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: resolve.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\CommentManagementController::resolve
 * @see app/Http/Controllers/Admin/CommentManagementController.php:89
 * @route '/admin/comment-reports/{report}/resolve'
 */
        resolveForm.post = (args: { report: number | { id: number } } | [report: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: resolve.url(args, options),
            method: 'post',
        })
    
    resolve.form = resolveForm
const commentReports = {
    resolve: Object.assign(resolve, resolve),
}

export default commentReports