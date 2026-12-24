import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
import sessions2b6d10 from './sessions'
/**
* @see \App\Http\Controllers\AccountDataController::exportMethod
 * @see app/Http/Controllers/AccountDataController.php:10
 * @route '/account/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/account/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AccountDataController::exportMethod
 * @see app/Http/Controllers/AccountDataController.php:10
 * @route '/account/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AccountDataController::exportMethod
 * @see app/Http/Controllers/AccountDataController.php:10
 * @route '/account/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AccountDataController::exportMethod
 * @see app/Http/Controllers/AccountDataController.php:10
 * @route '/account/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\AccountDataController::exportMethod
 * @see app/Http/Controllers/AccountDataController.php:10
 * @route '/account/export'
 */
    const exportMethodForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: exportMethod.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\AccountDataController::exportMethod
 * @see app/Http/Controllers/AccountDataController.php:10
 * @route '/account/export'
 */
        exportMethodForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: exportMethod.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\AccountDataController::exportMethod
 * @see app/Http/Controllers/AccountDataController.php:10
 * @route '/account/export'
 */
        exportMethodForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: exportMethod.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    exportMethod.form = exportMethodForm
/**
* @see \App\Http\Controllers\SessionManagementController::sessions
 * @see app/Http/Controllers/SessionManagementController.php:12
 * @route '/account/sessions'
 */
export const sessions = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sessions.url(options),
    method: 'get',
})

sessions.definition = {
    methods: ["get","head"],
    url: '/account/sessions',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\SessionManagementController::sessions
 * @see app/Http/Controllers/SessionManagementController.php:12
 * @route '/account/sessions'
 */
sessions.url = (options?: RouteQueryOptions) => {
    return sessions.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\SessionManagementController::sessions
 * @see app/Http/Controllers/SessionManagementController.php:12
 * @route '/account/sessions'
 */
sessions.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sessions.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\SessionManagementController::sessions
 * @see app/Http/Controllers/SessionManagementController.php:12
 * @route '/account/sessions'
 */
sessions.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: sessions.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\SessionManagementController::sessions
 * @see app/Http/Controllers/SessionManagementController.php:12
 * @route '/account/sessions'
 */
    const sessionsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: sessions.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\SessionManagementController::sessions
 * @see app/Http/Controllers/SessionManagementController.php:12
 * @route '/account/sessions'
 */
        sessionsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: sessions.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\SessionManagementController::sessions
 * @see app/Http/Controllers/SessionManagementController.php:12
 * @route '/account/sessions'
 */
        sessionsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: sessions.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    sessions.form = sessionsForm
/**
* @see \App\Http\Controllers\CommentController::comments
 * @see app/Http/Controllers/CommentController.php:144
 * @route '/account/comments'
 */
export const comments = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: comments.url(options),
    method: 'get',
})

comments.definition = {
    methods: ["get","head"],
    url: '/account/comments',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\CommentController::comments
 * @see app/Http/Controllers/CommentController.php:144
 * @route '/account/comments'
 */
comments.url = (options?: RouteQueryOptions) => {
    return comments.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CommentController::comments
 * @see app/Http/Controllers/CommentController.php:144
 * @route '/account/comments'
 */
comments.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: comments.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\CommentController::comments
 * @see app/Http/Controllers/CommentController.php:144
 * @route '/account/comments'
 */
comments.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: comments.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\CommentController::comments
 * @see app/Http/Controllers/CommentController.php:144
 * @route '/account/comments'
 */
    const commentsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: comments.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\CommentController::comments
 * @see app/Http/Controllers/CommentController.php:144
 * @route '/account/comments'
 */
        commentsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: comments.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\CommentController::comments
 * @see app/Http/Controllers/CommentController.php:144
 * @route '/account/comments'
 */
        commentsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: comments.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    comments.form = commentsForm
/**
* @see \App\Http\Controllers\ContactMessageController::messages
 * @see app/Http/Controllers/ContactMessageController.php:28
 * @route '/account/messages'
 */
export const messages = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: messages.url(options),
    method: 'get',
})

messages.definition = {
    methods: ["get","head"],
    url: '/account/messages',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ContactMessageController::messages
 * @see app/Http/Controllers/ContactMessageController.php:28
 * @route '/account/messages'
 */
messages.url = (options?: RouteQueryOptions) => {
    return messages.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ContactMessageController::messages
 * @see app/Http/Controllers/ContactMessageController.php:28
 * @route '/account/messages'
 */
messages.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: messages.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ContactMessageController::messages
 * @see app/Http/Controllers/ContactMessageController.php:28
 * @route '/account/messages'
 */
messages.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: messages.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ContactMessageController::messages
 * @see app/Http/Controllers/ContactMessageController.php:28
 * @route '/account/messages'
 */
    const messagesForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: messages.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ContactMessageController::messages
 * @see app/Http/Controllers/ContactMessageController.php:28
 * @route '/account/messages'
 */
        messagesForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: messages.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ContactMessageController::messages
 * @see app/Http/Controllers/ContactMessageController.php:28
 * @route '/account/messages'
 */
        messagesForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: messages.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    messages.form = messagesForm
const account = {
    export: Object.assign(exportMethod, exportMethod),
sessions: Object.assign(sessions, sessions2b6d10),
comments: Object.assign(comments, comments),
messages: Object.assign(messages, messages),
}

export default account