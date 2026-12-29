import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\ReadingListController::bookmarks
 * @see app/Http/Controllers/ReadingListController.php:10
 * @route '/saved'
 */
export const bookmarks = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bookmarks.url(options),
    method: 'get',
})

bookmarks.definition = {
    methods: ["get","head"],
    url: '/saved',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ReadingListController::bookmarks
 * @see app/Http/Controllers/ReadingListController.php:10
 * @route '/saved'
 */
bookmarks.url = (options?: RouteQueryOptions) => {
    return bookmarks.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ReadingListController::bookmarks
 * @see app/Http/Controllers/ReadingListController.php:10
 * @route '/saved'
 */
bookmarks.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bookmarks.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ReadingListController::bookmarks
 * @see app/Http/Controllers/ReadingListController.php:10
 * @route '/saved'
 */
bookmarks.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: bookmarks.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ReadingListController::bookmarks
 * @see app/Http/Controllers/ReadingListController.php:10
 * @route '/saved'
 */
    const bookmarksForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: bookmarks.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ReadingListController::bookmarks
 * @see app/Http/Controllers/ReadingListController.php:10
 * @route '/saved'
 */
        bookmarksForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: bookmarks.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ReadingListController::bookmarks
 * @see app/Http/Controllers/ReadingListController.php:10
 * @route '/saved'
 */
        bookmarksForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: bookmarks.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    bookmarks.form = bookmarksForm
/**
* @see \App\Http\Controllers\ReadingListController::history
 * @see app/Http/Controllers/ReadingListController.php:19
 * @route '/history'
 */
export const history = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: history.url(options),
    method: 'get',
})

history.definition = {
    methods: ["get","head"],
    url: '/history',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ReadingListController::history
 * @see app/Http/Controllers/ReadingListController.php:19
 * @route '/history'
 */
history.url = (options?: RouteQueryOptions) => {
    return history.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ReadingListController::history
 * @see app/Http/Controllers/ReadingListController.php:19
 * @route '/history'
 */
history.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: history.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ReadingListController::history
 * @see app/Http/Controllers/ReadingListController.php:19
 * @route '/history'
 */
history.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: history.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ReadingListController::history
 * @see app/Http/Controllers/ReadingListController.php:19
 * @route '/history'
 */
    const historyForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: history.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ReadingListController::history
 * @see app/Http/Controllers/ReadingListController.php:19
 * @route '/history'
 */
        historyForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: history.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ReadingListController::history
 * @see app/Http/Controllers/ReadingListController.php:19
 * @route '/history'
 */
        historyForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: history.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    history.form = historyForm
const ReadingListController = { bookmarks, history }

export default ReadingListController