import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\PollController::vote
 * @see app/Http/Controllers/PollController.php:14
 * @route '/polls/{poll}/vote'
 */
export const vote = (args: { poll: number | { id: number } } | [poll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: vote.url(args, options),
    method: 'post',
})

vote.definition = {
    methods: ["post"],
    url: '/polls/{poll}/vote',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\PollController::vote
 * @see app/Http/Controllers/PollController.php:14
 * @route '/polls/{poll}/vote'
 */
vote.url = (args: { poll: number | { id: number } } | [poll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { poll: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { poll: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    poll: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        poll: typeof args.poll === 'object'
                ? args.poll.id
                : args.poll,
                }

    return vote.definition.url
            .replace('{poll}', parsedArgs.poll.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\PollController::vote
 * @see app/Http/Controllers/PollController.php:14
 * @route '/polls/{poll}/vote'
 */
vote.post = (args: { poll: number | { id: number } } | [poll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: vote.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\PollController::vote
 * @see app/Http/Controllers/PollController.php:14
 * @route '/polls/{poll}/vote'
 */
    const voteForm = (args: { poll: number | { id: number } } | [poll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: vote.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\PollController::vote
 * @see app/Http/Controllers/PollController.php:14
 * @route '/polls/{poll}/vote'
 */
        voteForm.post = (args: { poll: number | { id: number } } | [poll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: vote.url(args, options),
            method: 'post',
        })
    
    vote.form = voteForm
const polls = {
    vote: Object.assign(vote, vote),
}

export default polls