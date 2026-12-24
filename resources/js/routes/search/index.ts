import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\LiveSearchController::__invoke
 * @see app/Http/Controllers/LiveSearchController.php:11
 * @route '/search/posts'
 */
export const posts = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: posts.url(options),
    method: 'get',
})

posts.definition = {
    methods: ["get","head"],
    url: '/search/posts',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\LiveSearchController::__invoke
 * @see app/Http/Controllers/LiveSearchController.php:11
 * @route '/search/posts'
 */
posts.url = (options?: RouteQueryOptions) => {
    return posts.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\LiveSearchController::__invoke
 * @see app/Http/Controllers/LiveSearchController.php:11
 * @route '/search/posts'
 */
posts.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: posts.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\LiveSearchController::__invoke
 * @see app/Http/Controllers/LiveSearchController.php:11
 * @route '/search/posts'
 */
posts.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: posts.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\LiveSearchController::__invoke
 * @see app/Http/Controllers/LiveSearchController.php:11
 * @route '/search/posts'
 */
    const postsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: posts.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\LiveSearchController::__invoke
 * @see app/Http/Controllers/LiveSearchController.php:11
 * @route '/search/posts'
 */
        postsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: posts.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\LiveSearchController::__invoke
 * @see app/Http/Controllers/LiveSearchController.php:11
 * @route '/search/posts'
 */
        postsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: posts.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    posts.form = postsForm
const search = {
    posts: Object.assign(posts, posts),
}

export default search