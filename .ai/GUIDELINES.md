# AI Guidelines: Church Hall Website

These instructions are for AI coding assistants working in this repository. Read them before making changes. If a rule here conflicts with a direct request from the developer, follow the developer and mention the conflict.

## 1. Project overview

A website for a church hall. Main features:

- Standard content pages managed in **Twill CMS** (pages, news, room descriptions, etc.).
- A **multi-room bookings calendar**.
  - The **general public can view** when each room is in use (read-only).
  - **Only logged-in admin users can create, edit, move or delete bookings.**

### Stack

| Area | Choice |
| --- | --- |
| Backend | Laravel + [Twill CMS](https://twillcms.com) |
| Front-end pages | Blade templates, with Vue 3 "islands" where interactivity is needed |
| UI components | [OpenVue](https://openvue.dev/) (MIT fork of PrimeVue 4.5.5) |
| Calendar | FullCalendar with the official Vue 3 wrapper (`@fullcalendar/vue3`) |
| Bundler | Vite |
| PHP style | Laravel Pint |
| JS/Vue/CSS style | Prettier + ESLint |

Check `composer.json` and `package.json` for exact versions before using version-specific APIs. Do not assume; look.

## 2. Guiding principles

1. **Public-first, privacy-safe.** Public visitors only ever see what they need: which room, when, and a neutral label. Never leak booker names, contact details, internal notes or pricing to unauthenticated users.
2. **Server-side authorisation is the source of truth.** Hiding an edit button in Vue is cosmetic. Every write endpoint must enforce auth and authorisation in Laravel.
3. **Use Twill's conventions.** Prefer modules, repositories, blocks and form fields over custom admin pages. Do not fight the framework.
4. **Blade by default, Vue where it earns its place.** Static and content-driven pages stay in Blade. Use Vue only for interactive pieces (the calendar, booking dialogs, filters).
5. **Small, reviewable changes.** Match existing patterns in the codebase before introducing new ones.

## 3. Repository conventions

Adapt this map to the real structure; if the repo differs, the repo wins.

```
app/
  Models/                       Eloquent models (Twill models extend Twill\Models\Model / use Twill traits)
  Repositories/                 Twill repositories (one per module)
  Http/Controllers/Twill/       Twill admin controllers
  Http/Controllers/             Public controllers
  Http/Controllers/Api/         Public read endpoints and authenticated write endpoints for the calendar
  Http/Requests/                Form Requests (validation)
  Policies/                     Authorisation policies
config/twill.php                Twill config
routes/twill.php                Twill admin routes
routes/web.php                  Public routes
routes/api.php                  Calendar JSON endpoints (if used)
resources/views/                Blade views and components
resources/views/site/blocks/    Twill block front-end views
resources/js/                   Vite entry points, Vue islands and components
resources/css/                  Front-end styles
```

## 4. Twill CMS rules

- Generate scaffolding with Artisan rather than hand-writing it: `php artisan twill:make:module`, `twill:make:block`, `twill:make:repeater`, `twill:make:capsule` (use capsules only if the project already uses them).
- Keep Twill admin pieces (modules, blocks, form fields, navigation in `config/twill-navigation.php`) separate from public site code.
- **Never edit anything in `vendor/`.** Extend or override through config, service providers or published views.
- Use Twill's built-in features before inventing replacements: media library (`HasMedias`), slugs (`HasSlug`), publishing, revisions, translations and permissions.
- Block views live under `resources/views/site/blocks/` and must be Blade. Blocks must not depend on Vue unless the block is explicitly an interactive island.
- Custom Vue for the Twill **admin** is built with Twill's own build pipeline (`php artisan twill:build`). Do not mix it with the public site's Vite setup.
- After changing migrations or modules, remind the developer to run `php artisan migrate` and any required `twill:build`. Do not run destructive database commands (`migrate:fresh`, `db:wipe`) without explicit permission.

## 5. Bookings domain model

Suggested shape (confirm against existing migrations before adding anything):

- **Room**: name, slug, description, capacity, colour (used in the calendar), display order, published flag. Managed as a Twill module.
- **Booking**: room, title, start, end, all-day flag, public label, internal notes, booker name and contact details, recurrence info (if used), created/updated by. Managed as a Twill module and/or through the authenticated calendar UI.

Rules:

- Store all datetimes in **UTC**; display in **Europe/London**. Be careful with British Summer Time transitions, especially for recurring weekly bookings.
- **Prevent double-booking** of the same room: validate overlaps on the server (in a Form Request or repository method), covering create, update and drag/resize moves. Use a half-open interval (`start < other.end AND end > other.start`) so back-to-back bookings are allowed.
- Validate `end > start`.
- Soft delete bookings unless told otherwise.
- Recurring bookings: decide on one approach (server-side expansion or the FullCalendar RRule plugin) and keep it consistent. Do not mix approaches without discussion.

## 6. Authentication and authorisation

- Twill has its own admin guard (`twill_users` by default). **Admin users are Twill users**; do not build a second user system.
- Public calendar routes must work without authentication and must be **read-only**.
- Any route that creates, updates or deletes a booking must:
  1. use Twill's admin auth middleware / guard (check what `config/twill.php` and the Twill version provide),
  2. check a policy or permission (e.g. `$this->authorize('update', $booking)`),
  3. validate input with a Form Request.
- On the front-end, the calendar island receives an `editable` flag from Blade, derived on the server from the admin guard. Treat it purely as UI state.
- Protect state-changing requests with CSRF (include the token for `fetch`/Axios calls from Vue).
- Add feature tests proving: guests get `401/403/redirect` on write endpoints, and guests never receive private fields from the read endpoint.

## 7. Calendar API

Two separate concerns; keep them in separate controllers/resources.

**Public read endpoint** (unauthenticated)

- Accepts FullCalendar's `start`/`end` query params (ISO 8601) and an optional `rooms[]` filter.
- Returns only published rooms' bookings, using a dedicated API Resource that exposes a whitelist of fields: `id`, `title` (public label, e.g. "Booked" or "Toddler Group"), `start`, `end`, `allDay`, `room` (id/name/colour).
- Only query the requested date range; never return the full table.
- Add sensible caching and eager-load relationships to avoid N+1 queries.

**Authenticated write endpoints** (admin only)

- `POST`, `PUT/PATCH`, `DELETE` for bookings, plus anything needed for FullCalendar's `eventDrop` / `eventResize`.
- Return JSON validation errors (422) that the Vue island can display.
- Admin users may additionally receive private fields (notes, contact details) from a separate admin-only resource. Never add these to the public resource.

## 8. Front-end architecture

### Blade

- Layouts and shared pieces are Blade components under `resources/views/components/`.
- Pass server data to Vue islands via `data-*` attributes (JSON-encoded) or a small inline `<script type="application/json">`, never by interpolating into inline JavaScript.
- Use `@vite([...])` to load assets. Only load the calendar bundle on pages that need it.
- Keep markup semantic and accessible (landmarks, headings in order, labelled controls, visible focus states).

### Vue islands

- Vue 3 with the Composition API and `<script setup>`. No Options API in new code.
- Mount Vue per page section ("island"), not as one SPA covering the site. Share app setup (OpenVue plugin and theme config) through a single helper in `resources/js/` rather than duplicating it per island.
- Components are PascalCase single-file components in `resources/js/components/`; composables are `useThing.js` in `resources/js/composables/`.
- Keep API calls in composables or a small API module, not scattered through templates.
- Match the project's existing language choice (JS or TypeScript). Do not introduce TypeScript into a JS codebase unprompted.

### OpenVue

OpenVue is a fork of **PrimeVue 4.5.5** with the same API, themes and pass-through styling. Only the package names differ.

- Install: `npm install openvue @openvue/themes`.
- Import from `openvue/...` and `@openvue/themes/...`, **never from `primevue/...` or `@primeuix/themes/...`**. Most online examples and AI training data use PrimeVue names, so translate them:

```js
// PrimeVue example you may see online     -> use this instead
import PrimeVue from 'primevue/config'     // import PrimeVue from 'openvue/config'
import Aura from '@primeuix/themes/aura'   // import Aura from '@openvue/themes/aura'
import Button from 'primevue/button'       // import Button from 'openvue/button'
```

- Plugin setup keeps the PrimeVue-style API:

```js
import { createApp } from 'vue';
import PrimeVue from 'openvue/config';
import Aura from '@openvue/themes/aura';

createApp(Component).use(PrimeVue, { theme: { preset: Aura } }).mount(el);
```

- Import components individually (`openvue/dialog`, `openvue/button`, `openvue/select`, ...) to keep bundles small. Do not register everything globally.
- Use OpenVue for dialogs, buttons, form inputs (`InputText`, `DatePicker`, `Select`, `ToggleSwitch`), toasts and confirmation prompts in the booking UI. Do not hand-roll these.
- Style via design tokens / presets and pass-through (`pt`) props before writing custom CSS. Check the component docs at <https://openvue.dev/components> when unsure about a prop, because the PrimeVue 4 docs are equivalent but the package names differ.
- Keep icons consistent with whatever icon set the project has already adopted.

### FullCalendar

- Use `@fullcalendar/vue3` with the free plugins: `@fullcalendar/daygrid`, `@fullcalendar/timegrid`, `@fullcalendar/list`, `@fullcalendar/interaction`.
- **Do not use FullCalendar Premium plugins** (e.g. resource timeline / resource time grid) without explicit approval, as they need a commercial licence. Represent rooms through colour-coding, a room filter and a legend instead.
- Configure through a single `calendarOptions` object (computed/reactive). Load events via the `events` function or event source URL pointing at the public read endpoint, so FullCalendar fetches only the visible range.
- Set `timeZone: 'Europe/London'` (or derive from config), `firstDay: 1`, and a 24-hour clock.
- When `editable` is false: `editable: false`, `selectable: false`, no event-click edit dialog. Clicking an event may show a read-only popover with public details.
- When `editable` is true: enable `selectable`, `editable`, handle `select`, `eventClick`, `eventDrop` and `eventResize`. **Revert** the change (`info.revert()`) if the server rejects it, and show the validation message in a toast.
- Make the calendar responsive: switch to list or day view on narrow screens.
- Provide a text/list alternative view for accessibility and for users who struggle with grid calendars.

## 9. Coding standards

Run the relevant tools before considering a task finished. Do not disable rules to make a warning go away; fix the cause, or ask.

### PHP: Laravel Pint

- Config in `pint.json` (use the Laravel preset unless the repo says otherwise).
- Format: `vendor/bin/pint`
- Check only: `vendor/bin/pint --test`
- Use strict, typed code where practical: return types, typed properties, constructor promotion, enums for fixed sets (e.g. booking status).
- Prefer Form Requests, API Resources, policies and actions/repository methods over fat controllers.
- Follow Laravel naming conventions (singular models, plural tables, `snake_case` columns, `camelCase` methods).

### JavaScript / Vue / CSS: Prettier and ESLint

- Prettier handles formatting; ESLint (with `eslint-plugin-vue` and `eslint-config-prettier`) handles code quality. ESLint must not duplicate Prettier's formatting rules.
- Format: `npx prettier --write resources/js resources/css`
- Lint: `npx eslint resources/js --fix`
- Check only (CI-style): `npx prettier --check .` and `npx eslint .`
- Use `vue/vue3-recommended` (or the flat-config equivalent) as the baseline. Require `<script setup>`, multi-word component names, and no unused variables.
- **Blade files are not formatted by Prettier** unless a Blade Prettier plugin is explicitly configured in the repo. Do not reformat Blade files wholesale; keep diffs minimal.
- Do not reformat files you are not otherwise changing.

### General

- Keep commits focused. Do not mix formatting-only changes with functional changes.
- Prefer clear names over comments; comment the *why*, not the *what*.
- No `dd()`, `dump()`, `console.log()` or commented-out code in finished work.

## 10. Testing

- Use PHPUnit
- Feature tests for: public calendar feed (range filtering, private fields excluded, unpublished rooms excluded), booking CRUD (admin only), overlap rejection, and BST/GMT boundary handling.
- Unit tests for overlap logic and recurrence expansion.
- Use factories for `Room` and `Booking`. Do not rely on seeded production-like data in tests.
- Test only the changed files when finishing backend work. Do not run `php artisan test` on the entire test base.

## 11. Security and data protection

- Treat booker names, emails, phone numbers and notes as personal data (UK GDPR). Expose them only to authorised admins and only where needed.
- Escape output in Blade with `{{ }}`; use `{!! !!}` only for trusted, sanitised content (e.g. Twill WYSIWYG output that has already been handled).
- Never commit secrets, `.env` files or real user data. Do not hard-code credentials, API keys or admin emails.
- Rate-limit any public HTTP POST calls.

## 12. Things to avoid

- Do not import from `primevue/*` or `@primeuix/*`; use `openvue/*` and `@openvue/*`.
- Do not use FullCalendar Premium features without approval.
- Do not turn the whole site into a Vue SPA.
- Do not add a second authentication system alongside Twill's.
- Do not add public endpoints that return unfiltered model data (`return Booking::all()`).
- Do not edit `vendor/` or Twill's compiled assets by hand.
- Do not add new dependencies (Composer or npm) without saying why; prefer what is already installed.
- Do not run destructive database or git commands without asking.

## 13. Workflow checklist for AI assistants

Before finishing a task:

1. Does the change follow existing patterns in the repo?
2. Is authorisation enforced on the server for anything that writes data?
3. Does the public output contain only whitelisted fields?
4. Have tests been added or updated, and do they pass?
5. Have Pint, Prettier and ESLint been run with no errors?
6. Have any follow-up steps been listed for the developer (migrations, `npm run build`, `twill:build`, cache clears)?

When requirements are unclear (especially around who can see or edit what), ask a short clarifying question rather than guessing.
