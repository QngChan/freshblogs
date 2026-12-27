import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\ImpersonationController::leave
 * @see app/Http/Controllers/Admin/ImpersonationController.php:31
 * @route '/impersonation'
 */
export const leave = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: leave.url(options),
    method: 'delete',
})

leave.definition = {
    methods: ["delete"],
    url: '/impersonation',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\ImpersonationController::leave
 * @see app/Http/Controllers/Admin/ImpersonationController.php:31
 * @route '/impersonation'
 */
leave.url = (options?: RouteQueryOptions) => {
    return leave.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ImpersonationController::leave
 * @see app/Http/Controllers/Admin/ImpersonationController.php:31
 * @route '/impersonation'
 */
leave.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: leave.url(options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\ImpersonationController::leave
 * @see app/Http/Controllers/Admin/ImpersonationController.php:31
 * @route '/impersonation'
 */
    const leaveForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: leave.url({
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ImpersonationController::leave
 * @see app/Http/Controllers/Admin/ImpersonationController.php:31
 * @route '/impersonation'
 */
        leaveForm.delete = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: leave.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    leave.form = leaveForm
const impersonation = {
    leave: Object.assign(leave, leave),
}

export default impersonation