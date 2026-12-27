import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\MaintenancePageController::__invoke
 * @see app/Http/Controllers/MaintenancePageController.php:14
 * @route '/maintenance'
 */
const MaintenancePageController = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MaintenancePageController.url(options),
    method: 'get',
})

MaintenancePageController.definition = {
    methods: ["get","head"],
    url: '/maintenance',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\MaintenancePageController::__invoke
 * @see app/Http/Controllers/MaintenancePageController.php:14
 * @route '/maintenance'
 */
MaintenancePageController.url = (options?: RouteQueryOptions) => {
    return MaintenancePageController.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\MaintenancePageController::__invoke
 * @see app/Http/Controllers/MaintenancePageController.php:14
 * @route '/maintenance'
 */
MaintenancePageController.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MaintenancePageController.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\MaintenancePageController::__invoke
 * @see app/Http/Controllers/MaintenancePageController.php:14
 * @route '/maintenance'
 */
MaintenancePageController.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: MaintenancePageController.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\MaintenancePageController::__invoke
 * @see app/Http/Controllers/MaintenancePageController.php:14
 * @route '/maintenance'
 */
    const MaintenancePageControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: MaintenancePageController.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\MaintenancePageController::__invoke
 * @see app/Http/Controllers/MaintenancePageController.php:14
 * @route '/maintenance'
 */
        MaintenancePageControllerForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: MaintenancePageController.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\MaintenancePageController::__invoke
 * @see app/Http/Controllers/MaintenancePageController.php:14
 * @route '/maintenance'
 */
        MaintenancePageControllerForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: MaintenancePageController.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    MaintenancePageController.form = MaintenancePageControllerForm
export default MaintenancePageController