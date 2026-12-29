import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\FeedController::loadMore
 * @see app/Http/Controllers/FeedController.php:30
 * @route '/feed/load-more'
 */
export const loadMore = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: loadMore.url(options),
    method: 'get',
})

loadMore.definition = {
    methods: ["get","head"],
    url: '/feed/load-more',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\FeedController::loadMore
 * @see app/Http/Controllers/FeedController.php:30
 * @route '/feed/load-more'
 */
loadMore.url = (options?: RouteQueryOptions) => {
    return loadMore.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\FeedController::loadMore
 * @see app/Http/Controllers/FeedController.php:30
 * @route '/feed/load-more'
 */
loadMore.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: loadMore.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\FeedController::loadMore
 * @see app/Http/Controllers/FeedController.php:30
 * @route '/feed/load-more'
 */
loadMore.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: loadMore.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\FeedController::loadMore
 * @see app/Http/Controllers/FeedController.php:30
 * @route '/feed/load-more'
 */
    const loadMoreForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: loadMore.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\FeedController::loadMore
 * @see app/Http/Controllers/FeedController.php:30
 * @route '/feed/load-more'
 */
        loadMoreForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: loadMore.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\FeedController::loadMore
 * @see app/Http/Controllers/FeedController.php:30
 * @route '/feed/load-more'
 */
        loadMoreForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: loadMore.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    loadMore.form = loadMoreForm
const feed = {
    loadMore: Object.assign(loadMore, loadMore),
}

export default feed