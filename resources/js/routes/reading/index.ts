import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\ReadingListController::saved
 * @see app/Http/Controllers/ReadingListController.php:10
 * @route '/saved'
 */
export const saved = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: saved.url(options),
    method: 'get',
})

saved.definition = {
    methods: ["get","head"],
    url: '/saved',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ReadingListController::saved
 * @see app/Http/Controllers/ReadingListController.php:10
 * @route '/saved'
 */
saved.url = (options?: RouteQueryOptions) => {
    return saved.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ReadingListController::saved
 * @see app/Http/Controllers/ReadingListController.php:10
 * @route '/saved'
 */
saved.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: saved.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ReadingListController::saved
 * @see app/Http/Controllers/ReadingListController.php:10
 * @route '/saved'
 */
saved.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: saved.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ReadingListController::saved
 * @see app/Http/Controllers/ReadingListController.php:10
 * @route '/saved'
 */
    const savedForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: saved.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ReadingListController::saved
 * @see app/Http/Controllers/ReadingListController.php:10
 * @route '/saved'
 */
        savedForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: saved.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ReadingListController::saved
 * @see app/Http/Controllers/ReadingListController.php:10
 * @route '/saved'
 */
        savedForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: saved.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    saved.form = savedForm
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
const reading = {
    saved: Object.assign(saved, saved),
history: Object.assign(history, history),
}

export default reading