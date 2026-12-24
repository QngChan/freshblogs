import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\MarketingController::__invoke
 * @see app/Http/Controllers/MarketingController.php:13
 * @route '/'
 */
const MarketingController = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MarketingController.url(options),
    method: 'get',
})

MarketingController.definition = {
    methods: ["get","head"],
    url: '/',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\MarketingController::__invoke
 * @see app/Http/Controllers/MarketingController.php:13
 * @route '/'
 */
MarketingController.url = (options?: RouteQueryOptions) => {
    return MarketingController.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\MarketingController::__invoke
 * @see app/Http/Controllers/MarketingController.php:13
 * @route '/'
 */
MarketingController.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MarketingController.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\MarketingController::__invoke
 * @see app/Http/Controllers/MarketingController.php:13
 * @route '/'
 */
MarketingController.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: MarketingController.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\MarketingController::__invoke
 * @see app/Http/Controllers/MarketingController.php:13
 * @route '/'
 */
    const MarketingControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: MarketingController.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\MarketingController::__invoke
 * @see app/Http/Controllers/MarketingController.php:13
 * @route '/'
 */
        MarketingControllerForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: MarketingController.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\MarketingController::__invoke
 * @see app/Http/Controllers/MarketingController.php:13
 * @route '/'
 */
        MarketingControllerForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: MarketingController.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    MarketingController.form = MarketingControllerForm
export default MarketingController