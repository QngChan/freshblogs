# Fresh Blogs Fourmeta-Inspired Landing Design

## Goal

Refresh the public Fresh Blogs landing page with the editorial confidence, motion rhythm, and visual restraint observed on Fourmeta while keeping Fresh Blogs' Turkish technology/design/productivity identity and existing Laravel Blade architecture.

## Direction

Use an original interpretation, not a pixel-for-pixel copy. The design borrows the principles of large type, wide negative space, horizontal discovery, scroll-led reveals, compact metadata, and controlled hover motion. Fourmeta's own images/video remain excluded; Fresh Blogs uses licensed or self-created media with an asset source recorded in `AI-CONTEXT.md`.

## Page structure

1. Header: compact Fresh Blogs mark, simple navigation, a single high-emphasis “Akışı keşfet” action.
2. Hero: oversized Turkish headline, short product statement, two actions, and an abstract technology editorial video/image field.
3. Marquee: slow, reduced-motion-safe keyword strip for “Teknoloji / Tasarım / Üretkenlik”.
4. Featured feed: server-rendered latest published posts in a horizontal card track with drag/scroll affordance and a “Tüm akışı gör” link.
5. Metrics: three quiet statistics derived from published posts, users, and categories; no invented numbers.
6. Editorial statement: a large text block explaining the Fresh Blogs point of view.
7. Final CTA: create an account and publish a first post.

## Motion system

- Reveal sections with opacity + translateY, using IntersectionObserver.
- Use 0.7–1.0 second cubic-bezier transitions for hero and section reveals.
- Add small hover scale/translate interactions to cards and CTA arrows.
- Keep the marquee slow and pause it on hover/focus.
- Respect `prefers-reduced-motion: reduce`: reveal content immediately, disable marquee movement and parallax.
- Do not add a new frontend dependency; use existing GSAP only if the existing bundle already contains it, otherwise use CSS/vanilla JS.

## Visual tokens

- Background: near-black graphite for the marketing page, with warm off-white content text.
- Accent: electric mint/green derived from Fresh Blogs, used only for primary actions, labels, and signals.
- Surfaces: translucent graphite layers with subtle borders, not heavy shadows.
- Type: existing Instrument Sans/system stack, oversized display scale with tight tracking and readable body copy.
- Media: technology workspace, interface, code, typography, and abstract motion visuals; no Fourmeta assets.

## Data and architecture

- Keep the route `GET /` and the Blade view `marketing.home`.
- Update the route/controller only if necessary to provide latest published posts and aggregate metrics.
- Keep all visible markup Blade; only the motion controller is a small browser JavaScript module.
- Use named routes for feed, login, register, and post detail links.

## Acceptance criteria

- Landing page feels visually distinct from the old orbit-only hero and has a clear editorial rhythm.
- Fourmeta-inspired motion exists in the hero, section reveals, marquee, and cards.
- No copyrighted Fourmeta media is copied.
- Light/dark appearance remains readable and reduced motion removes nonessential movement.
- Mobile layout is usable without horizontal page overflow; the featured track may scroll horizontally inside its own region.
- `npm.cmd run build`, `npm.cmd run types:check`, `php artisan view:cache --no-interaction`, and the existing Pest suite pass.
