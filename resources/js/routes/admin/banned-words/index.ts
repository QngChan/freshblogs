import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\BannedWordController::edit
 * @see app/Http/Controllers/Admin/BannedWordController.php:15
 * @route '/admin/banned-words'
 */
export const edit = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/admin/banned-words',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\BannedWordController::edit
 * @see app/Http/Controllers/Admin/BannedWordController.php:15
 * @route '/admin/banned-words'
 */
edit.url = (options?: RouteQueryOptions) => {
    return edit.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\BannedWordController::edit
 * @see app/Http/Controllers/Admin/BannedWordController.php:15
 * @route '/admin/banned-words'
 */
edit.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\BannedWordController::edit
 * @see app/Http/Controllers/Admin/BannedWordController.php:15
 * @route '/admin/banned-words'
 */
edit.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\BannedWordController::edit
 * @see app/Http/Controllers/Admin/BannedWordController.php:15
 * @route '/admin/banned-words'
 */
    const editForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\BannedWordController::edit
 * @see app/Http/Controllers/Admin/BannedWordController.php:15
 * @route '/admin/banned-words'
 */
        editForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\BannedWordController::edit
 * @see app/Http/Controllers/Admin/BannedWordController.php:15
 * @route '/admin/banned-words'
 */
        editForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit.form = editForm
/**
* @see \App\Http\Controllers\Admin\BannedWordController::update
 * @see app/Http/Controllers/Admin/BannedWordController.php:23
 * @route '/admin/banned-words'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/admin/banned-words',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Admin\BannedWordController::update
 * @see app/Http/Controllers/Admin/BannedWordController.php:23
 * @route '/admin/banned-words'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\BannedWordController::update
 * @see app/Http/Controllers/Admin/BannedWordController.php:23
 * @route '/admin/banned-words'
 */
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Admin\BannedWordController::update
 * @see app/Http/Controllers/Admin/BannedWordController.php:23
 * @route '/admin/banned-words'
 */
    const updateForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url({
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\BannedWordController::update
 * @see app/Http/Controllers/Admin/BannedWordController.php:23
 * @route '/admin/banned-words'
 */
        updateForm.put = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
const bannedWords = {
    edit: Object.assign(edit, edit),
update: Object.assign(update, update),
}

export default bannedWords