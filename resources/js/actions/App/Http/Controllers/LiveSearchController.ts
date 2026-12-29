import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\LiveSearchController::__invoke
 * @see app/Http/Controllers/LiveSearchController.php:11
 * @route '/search/posts'
 */
const LiveSearchController = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LiveSearchController.url(options),
    method: 'get',
})

LiveSearchController.definition = {
    methods: ["get","head"],
    url: '/search/posts',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\LiveSearchController::__invoke
 * @see app/Http/Controllers/LiveSearchController.php:11
 * @route '/search/posts'
 */
LiveSearchController.url = (options?: RouteQueryOptions) => {
    return LiveSearchController.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\LiveSearchController::__invoke
 * @see app/Http/Controllers/LiveSearchController.php:11
 * @route '/search/posts'
 */
LiveSearchController.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LiveSearchController.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\LiveSearchController::__invoke
 * @see app/Http/Controllers/LiveSearchController.php:11
 * @route '/search/posts'
 */
LiveSearchController.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: LiveSearchController.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\LiveSearchController::__invoke
 * @see app/Http/Controllers/LiveSearchController.php:11
 * @route '/search/posts'
 */
    const LiveSearchControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: LiveSearchController.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\LiveSearchController::__invoke
 * @see app/Http/Controllers/LiveSearchController.php:11
 * @route '/search/posts'
 */
        LiveSearchControllerForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: LiveSearchController.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\LiveSearchController::__invoke
 * @see app/Http/Controllers/LiveSearchController.php:11
 * @route '/search/posts'
 */
        LiveSearchControllerForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: LiveSearchController.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    LiveSearchController.form = LiveSearchControllerForm
export default LiveSearchController