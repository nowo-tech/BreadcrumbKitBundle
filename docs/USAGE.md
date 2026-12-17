# Usage

## Table of contents

- [Twig functions](#twig-functions)
- [Current crumb label (page title)](#current-crumb-label-page-title)
- [Presentation (home icon, hide on home)](#presentation-home-icon-hide-on-home)
- [Collapse on narrow screens](#collapse-on-narrow-screens)
- [Console commands](#console-commands)
- [Trail enrichers (events)](#trail-enrichers-events)
  - [Changing labels without rebuilding the view (2.22)](#changing-labels-without-rebuilding-the-view-222)
- [Standard Symfony host](#standard-symfony-host)
- [Using it from a DDD / hexagonal application](#using-it-from-a-ddd--hexagonal-application)
- [Overriding templates and translations](#overriding-templates-and-translations)
  - [Twig templates (REQ-TWIG-001)](#twig-templates-req-twig-001)
  - [Overriding translations (REQ-I18N-001)](#overriding-translations-req-i18n-001)
- [Theme slots of the trail](#theme-slots-of-the-trail)
- [Customising the dashboard](#customising-the-dashboard)
- [Data model (summary)](#data-model-summary)
- [Parameters named differently in the current route](#parameters-named-differently-in-the-current-route)
- [Links the user cannot open](#links-the-user-cannot-open)
- [Caching](#caching)
- [Testing: breadcrumb coverage](#testing-breadcrumb-coverage)
- [Scrollbars](#scrollbars)

## Twig functions

Render the default breadcrumb markup (uses the bundle template):

```twig
{{ breadcrumb_render() }}
{{ breadcrumb_render('admin') }}
{# Optional: custom template, then context key (same as loader): #}
{{ breadcrumb_render('default', '@NowoBreadcrumbKitBundle/breadcrumb.html.twig', '') }}
```

When `inline_edit` is configured, `breadcrumb_render()` passes `breadcrumb_inline_edit` (`show`, `iframe_url`, `modal_title`) into the template; override the bundle template if you need different UI.

Build a custom layout from resolved nodes:

```twig
{% for node in breadcrumb_trail('default', '') %}
    {% if node.url %}<a href="{{ node.url }}">{{ node.label }}</a>{% else %}{{ node.label }}{% endif %}
{% endfor %}
```

Optional dashboard link in your admin shell:

```twig
{% set url = breadcrumb_kit_dashboard_collections_url() %}
{% if url %}<a href="{{ url }}">Breadcrumb Kit</a>{% endif %}
```

## Current crumb label (page title)

Since 2.17 the page being rendered can name the current (last) crumb for the current request, e.g. a Wiki page title
instead of the item's static label "Page". Without a label nothing changes.

**Twig:** call it at the top of the page template, **outside any block**:

```twig
{% extends 'wiki/layout.html.twig' %}
{% do breadcrumb_current_label(page.title) %}

{% block content %}<h1>{{ page.title }}</h1>{% endblock %}
```

Twig runs the top-level code of a child template before its layout renders anything, so this works whether the layout
prints `{{ breadcrumb_render() }}` before or after the content block.

**PHP:** inject `Nowo\BreadcrumbKitBundle\Service\BreadcrumbCurrentLabelInterface` (controller, application service or
view-model builder):

```php
use Nowo\BreadcrumbKitBundle\Service\BreadcrumbCurrentLabelInterface;

final class ShowPageController
{
    public function __construct(private BreadcrumbCurrentLabelInterface $breadcrumbLabel) {}

    public function __invoke(Page $page): Response
    {
        $this->breadcrumbLabel->setCurrentLabel($page->getTitle());

        return $this->render('wiki/page.html.twig', ['page' => $page]);
    }
}
```

**Render order.** The label must be set before the trail is built. Safe places: the controller, or the top of the
child template (above). Setting it **inside a block** only works when that block renders before the trail; with the
trail in the layout header and the call inside `{% block content %}`, the trail is already printed and keeps the item
label.

**Translation (optional).** By default the label is plain text and is not translated. Pass a domain to treat it as a
message key, translated in the request locale; a `TranslatableInterface` (e.g. `t('wiki.page', {...}, 'wiki')`) is
translated as well:

```twig
{% do breadcrumb_current_label('wiki.crumb.page', 'wiki', {'%title%': page.title}) %}
```

```php
$this->breadcrumbLabel->setCurrentLabel('wiki.crumb.page', 'wiki', ['%title%' => $page->getTitle()]);
$this->breadcrumbLabel->setCurrentLabel(new TranslatableMessage('wiki.crumb.page', ['%title%' => $title], 'wiki'));
```

**Rules.**

- Plain one-line text: format characters (bidi controls such as U+202E, zero-width characters) are removed, line
  breaks and control characters become spaces, whitespace collapses and the label is cut at 255 characters. A label
  that is not valid UTF-8 is ignored as a whole: the item's own label stays. HTML is **not** stripped: the bundle
  templates escape it, so `<b>` shows as text. A custom template that prints `node.label|raw` loses that protection.
- `null` or a blank string (or `clearCurrentLabel()`) restores the item's own label.
- **Scope.** The label belongs to the route of the request being handled when you set it, with the same scalar route
  parameters. It names the current crumb only in a trail built for that route, and only when the matched item names
  that route itself: a generic item (`*` with a path pattern or attributes) is a section and keeps its label. Trails
  of fragments and sub-requests for another route or other parameters (`render(path(...))`, ESI), and calls made
  outside a routed request (commands, messages), are not affected.
- **One slot per request.** A call from a fragment without a route (`render(controller(...))`) or outside HTTP does
  nothing and keeps the page's label; a blank label clears it. A routed fragment (`render(path(...))`) that sets a
  label replaces the page's: set it from the page, not from its fragments. Its link, icon and route parameters stay.
  `BreadcrumbTrailBuiltEvent` subscribers run afterwards and see the new label.
- **Several trails on one page.** By default every trail built for the route gets the label (for example a header and
  a footer trail). Restrict it with the collection code and / or context key:
  `{% do breadcrumb_current_label(page.title, collection = 'default') %}` or
  `setCurrentLabel($title, collection: 'default', contextKey: 'wiki')`.
- **Ports.** `BreadcrumbCurrentLabelInterface` is the write port (pages); `BreadcrumbCurrentLabelProviderInterface` is
  the read port the loader asks, with plain scalars only
  (`currentLabelFor($routeName, $routeParams, $collectionCode, $contextKey, $locale)`). The bundle's `BreadcrumbCurrentLabel` implements both; to replace it, alias both
  interfaces to your service.
- **Worker mode (FrankenPHP, kernel reset false):** the label belongs to one main request. It is cleared when a main
  request starts, fails or terminates, when a console command starts or ends and when a Messenger worker receives or
  finishes a message; it is also ignored once the main request it was set for is no longer the current one. None of
  this depends on `kernel.reset`.

## Presentation (home icon, hide on home)

Global defaults live under `nowo_breadcrumb_kit.presentation` (see [CONFIGURATION.md](CONFIGURATION.md)):

| Option | Effect |
|--------|--------|
| `home_icon` | Fallback icon/HTML for the first crumb when the collection has no `homeIcon` (or when it fails the icon allowlist). |
| `home_icon_replaces_label` | When `true` (default), first crumb shows the icon only; `aria-label` keeps the text label. |
| `hide_when_single_root` | When `true`, no trail is rendered if the only matched crumb is the root and it is the current page. |

Per collection, set `homeIcon` in the dashboard (text, emoji, inline SVG or simple inline HTML such as `<i class="bi bi-house"></i>`; event handlers, scripts and external links are rejected) and optionally `hide_when_single_root` inside **Responsive (JSON)**:

```json
{ "hide_when_single_root": true, "breakpoint": "md" }
```

Collection `homeIcon` wins over `presentation.home_icon`. Override `@NowoBreadcrumbKitBundle/_breadcrumb_crumb.html.twig` in your app for custom first-crumb markup.

## Collapse on narrow screens

Since **2.6.0** (spec [`004-collapse-narrow`](../specs/004-collapse-narrow/spec.md)), long trails can collapse GitHub-style on phones: below a width breakpoint the trail shows a **"…"** button, one separator and the **current crumb** (one line, ellipsis). The "…" button opens a dropdown listing every previous crumb in order (same labels, icons and links; non-link crumbs as text). Above the breakpoint the trail is unchanged and the "…" item is hidden. It is **opt-in**: with the option off (default), or when the trail has fewer than `min_items` crumbs, the HTML is byte-identical to 2.5.0.

![Collapsed trail at phone width with the previous pages menu open](images/usage/breadcrumb-collapse.webp)

**Global** (`config/packages/nowo_breadcrumb_kit.yaml`):

```yaml
nowo_breadcrumb_kit:
    presentation:
        collapse:
            enabled: true      # or simply `collapse: true`
            min_items: 3       # crumbs, current included (>= 2)
            breakpoint: '40rem' # px / rem / em, or an integer (pixels)
```

**Per collection** — key `collapse` in the collection **Responsive (JSON)** (`responsiveConfig`), which wins over the global value:

```json
{ "collapse": true }
{ "collapse": false }
{ "collapse": { "enabled": true, "min_items": 4, "breakpoint": "48rem" } }
```

A boolean toggles the option and keeps the global `min_items` / `breakpoint`. In an object every key is optional and a missing key keeps the global value (so `{ "collapse": { "breakpoint": "48rem" } }` only changes the breakpoint). Invalid values in the database (a `min_items` below 2, a breakpoint such as `"50%"`) are ignored key by key; they never break rendering. The older `responsiveConfig.breakpoint` key (printed as `data-breadcrumb-breakpoint`) is unrelated and unchanged.

**Markup** (only when the trail collapses; every normal item stays in the DOM):

```html
<div class="breadcrumb-kit" data-breadcrumb-collapse="40rem">
  <nav class="…" aria-label="Breadcrumb">
    <ol class="breadcrumb-list">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      … previous items and separators …
      <li class="breadcrumb-item breadcrumb-collapse">
        <details class="breadcrumb-collapse__details" data-bk-collapse>
          <summary class="breadcrumb-collapse__toggle" aria-label="Show previous pages" title="Show previous pages"><span aria-hidden="true">…</span></summary>
          <ol class="breadcrumb-collapse__menu" role="list" aria-label="Previous pages">
            <li class="breadcrumb-collapse__entry"><a class="breadcrumb-collapse__link" href="/"><span class="breadcrumb-icon" aria-hidden="true">…</span><span class="breadcrumb-collapse__label">Home</span></a></li>
            <li class="breadcrumb-collapse__entry"><span class="breadcrumb-collapse__text"><span class="breadcrumb-collapse__label">Shop</span></span></li>
          </ol>
        </details>
      </li>
      <li class="breadcrumb-separator" aria-hidden="true">…</li>
      <li class="breadcrumb-item is-current"><span aria-current="page">Product</span></li>
    </ol>
  </nav>
  <style nonce="…">…</style>
  <script src="/bundles/nowobreadcrumbkit/js/breadcrumb-collapse.js" defer></script>
</div>
```

The "…" item takes the collection `classItem` plus `breadcrumb-collapse`. In the menu the first crumb shows the home icon **and** its label (the trail may show the icon only). Labels are escaped; icons are printed raw like in the trail.

**Styles and behaviour**

- A nonce-stamped `<style>` (request attribute `csp_nonce`, like the inline editor) makes `.breadcrumb-kit` a size container (`container: breadcrumb-kit / inline-size`) and applies `@container breadcrumb-kit (width < <breakpoint>)`; browsers without container queries use `@media not all and (min-width: <breakpoint>)`. Below the breakpoint the list is a single non-wrapping flex row with `overflow: visible` (so the dropdown is not clipped), the current crumb truncates with an ellipsis, and the dropdown opens under the "…" button. The open animation only runs with `prefers-reduced-motion: no-preference`.
- The size container is its own stacking context: while the dropdown is open the wrapper gets `position: relative; z-index: var(--breadcrumb-kit-collapse-z, 30)` (via `:has()`), so it stays above positioned content that follows the trail.
- Because the wrapper is an inline-size container, it must take its width from its parent (normal block flow). If you place the trail in a shrink-to-fit context (inline-block, a flex item without `flex: 1` / `width`), give `.breadcrumb-kit` a width.
- `js/breadcrumb-collapse.js` (external, `defer`, delegated listeners, no inline handlers): **Escape** closes the open menu and puts focus back on the "…" toggle, a click **outside** closes it, choosing a **link** closes it. Without JavaScript the native `<details>` / `<summary>` disclosure still works (keyboard: Tab to "…", Enter / Space to toggle). Run `assets:install` after upgrading.

**Theming tokens** (custom properties with fallbacks; set them on `:root`, the wrapper or any ancestor — defaults use system colours, so they follow `color-scheme` light / dark):

| Token | Default | Used for |
|-------|---------|----------|
| `--breadcrumb-kit-collapse-bg` | `Canvas` | Dropdown background |
| `--breadcrumb-kit-collapse-fg` | `CanvasText` | Dropdown text |
| `--breadcrumb-kit-collapse-border` | `color-mix(in srgb, currentColor 25%, transparent)` | Toggle + dropdown border |
| `--breadcrumb-kit-collapse-hover-bg` | `color-mix(in srgb, currentColor 10%, transparent)` | Toggle hover / open, entry hover / focus |
| `--breadcrumb-kit-collapse-toggle-bg` | `transparent` | Toggle background |
| `--breadcrumb-kit-collapse-toggle-fg` | `inherit` | Toggle text ("…") |
| `--breadcrumb-kit-collapse-link` | `inherit` | Link entries |
| `--breadcrumb-kit-collapse-link-hover` | `--breadcrumb-kit-collapse-link` | Link entries on hover / focus |
| `--breadcrumb-kit-collapse-muted` | `color-mix(in srgb, currentColor 65%, transparent)` | Non-link entries |
| `--breadcrumb-kit-collapse-focus` | `Highlight` | Focus ring |
| `--breadcrumb-kit-collapse-radius` | `0.375rem` | Toggle, dropdown and entry radius |
| `--breadcrumb-kit-collapse-shadow` | `0 10px 30px rgb(0 0 0 / 0.18)` | Dropdown shadow |
| `--breadcrumb-kit-collapse-z` | `30` | `z-index` of the `.breadcrumb-kit` wrapper while the dropdown is open (the size container is its own stacking context) |
| `--breadcrumb-kit-collapse-max-width` | `min(20rem, 90vw)` | Dropdown max width |

Host rules on links inside the trail (for example `.my-trail a { color: … }`) also reach the dropdown links, which is usually what you want.

**Template overrides.** If you override `breadcrumb.html.twig`, add the three hooks of the bundle template: `data-breadcrumb-collapse="{{ trail.collapse.breakpoint }}"` on the wrapper when `trail.collapsible`, `{% include '@NowoBreadcrumbKitBundle/_breadcrumb_collapse.html.twig' with { trail: trail } only %}` right before the separator of the current crumb, and `{% include '@NowoBreadcrumbKitBundle/_breadcrumb_collapse_assets.html.twig' with { breakpoint: trail.collapse.breakpoint } %}` once inside the wrapper (the demo override shows all three). `trail.collapse` exposes `enabled`, `minItems` and `breakpoint`.

## Console commands

| Command | Purpose |
|---------|---------|
| `nowo_breadcrumb_kit:generate-migration` | Write a Doctrine migration for breadcrumb tables (`--update` for additive columns such as `path_pattern` / `match_attributes`). |
| `nowo_breadcrumb_kit:export` | Export collections to JSON (`--file`, optional `--code` / `--context-key`). |
| `nowo_breadcrumb_kit:import` | Import JSON (`--file`, `--strategy=skip_existing\|replace`). |
| `nowo_breadcrumb_kit:preview` | Resolve a trail for a synthetic request (`--collection`, `--path`, `--route`, `--route-params`, `--attributes`, `--locale`). |

```bash
php bin/console nowo_breadcrumb_kit:generate-migration --update
php bin/console nowo_breadcrumb_kit:preview --path=/shop/item --route='*' --attributes='{}'
```

## Trail enrichers (events)

After `BreadcrumbLoader` builds a view, it dispatches `Nowo\BreadcrumbKitBundle\Event\BreadcrumbTrailBuiltEvent`. Subscribers may call `setView()` to replace labels, URLs, or inject nodes.

```php
use Nowo\BreadcrumbKitBundle\Event\BreadcrumbTrailBuiltEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

final class EnrichBreadcrumbsSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [BreadcrumbTrailBuiltEvent::class => 'onTrail'];
    }

    public function onTrail(BreadcrumbTrailBuiltEvent $event): void
    {
        // $event->getView() / $event->setView(...)
    }
}
```

### Changing labels without rebuilding the view (2.22)

`BreadcrumbTrailView` and `BreadcrumbNode` are immutable; do not call the 10-argument constructor just to relabel a
crumb. Use the withers, which keep every other property (icons, classes, responsive config, collapse):

- `BreadcrumbTrailView::withNodes(array $nodes): static`: copy with only the nodes replaced.
- `BreadcrumbTrailView::withNode(int $index, BreadcrumbNode $node): static`: copy with one node replaced
  (`OutOfBoundsException` for an unknown index).
- `BreadcrumbTrailView::mapNodes(callable(BreadcrumbNode, int): BreadcrumbNode $mapper): static`: copy with every node
  mapped; returns the same instance when the mapper returned every node as it got it, so no "changed" flag is needed.
- `BreadcrumbNode::withLabel(string $label): static`.

```php
use Nowo\BreadcrumbKitBundle\Dto\BreadcrumbNode;
use Nowo\BreadcrumbKitBundle\Event\BreadcrumbTrailBuiltEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener]
final readonly class OrganizationNameBreadcrumbListener
{
    public function __invoke(BreadcrumbTrailBuiltEvent $event): void
    {
        $uuid = /* the organization UUID from $event->getRouteContext()->path */;
        $name = /* its display name, or null to keep the label */;
        if (null === $name) {
            return;
        }
        $event->setView($event->getView()->mapNodes(
            static fn (BreadcrumbNode $node): BreadcrumbNode => null !== $node->url && parse_url($node->url, \PHP_URL_PATH) === '/organizations/'.$uuid
                ? $node->withLabel($name)
                : $node,
        ));
    }
}
```

There is deliberately no separate "ancestor label provider" tag: `BreadcrumbTrailBuiltEvent` is already the extension
point for relabelling any crumb, and a second tagged hook would run in the same place with less context (route
context, request-free) and a second ordering rule. The listener is stateless, so it is safe in worker mode with kernel
reset false.

## Standard Symfony host

The zero-config default. Nothing below is required for a standard Symfony application:

- The two entities are attribute-mapped and live on the entity manager that maps them (usually your default one);
  `nowo_breadcrumb_kit.doctrine.entity_manager` stays null. Generate their migrations with
  `nowo_breadcrumb_kit:generate-migration` or your usual `doctrine:migrations:diff`.
- Render trails with `breadcrumb_render()` / `breadcrumb_trail()` and override templates under
  `templates/bundles/NowoBreadcrumbKitBundle/`.
- Ports you may implement as plain services: `BreadcrumbLinkAccessCheckerInterface` (which crumbs link),
  `BreadcrumbKitAccessCheckerInterface` (dashboard access, or just `security.access_roles`) and
  `BreadcrumbEditAccessCheckerInterface` (inline editor). They are wired by service id in the bundle config.
- Inline editor policy (2.18): implement `Contract\BreadcrumbEditAccessCheckerInterface` and list the service under
  `inline_edit.access_services`. The bundle builds a `Dto\BreadcrumbEditContext` from the current request and the
  firewall user:

```php
use Nowo\BreadcrumbKitBundle\Contract\BreadcrumbEditAccessCheckerInterface;
use Nowo\BreadcrumbKitBundle\Dto\BreadcrumbEditContext;

final class EditorsOnly implements BreadcrumbEditAccessCheckerInterface
{
    public function canEditInline(BreadcrumbEditContext $context): bool
    {
        return $context->hasRole('ROLE_EDITOR'); // anonymous: userIdentifier null, roles []
    }
}
```

  The context carries `routeName`, `routeParameters` (scalars), `locale`, `path`, `collectionCode`, `contextKey`,
  `userIdentifier` and `roles`. The user is the firewall's user of the current request; a request without a firewall
  (or a host without SecurityBundle) is anonymous. Anything but `true` hides the editor. The legacy
  `BreadcrumbInlineEditAccessCheckerInterface` (`Request` + `?UserInterface`) still works and is deprecated (removed in
  3.0); a service implementing both is asked through the new port only. See [UPGRADING](UPGRADING.md#to-2180).
- Trail enrichers subscribe to `BreadcrumbTrailBuiltEvent` (see [Trail enrichers](#trail-enrichers-events)).

## Using it from a DDD / hexagonal application

**Layer:** a self-contained bounded context (navigation catalogue) with its own presentation. Breadcrumb Kit owns
two tables (`dashboard_breadcrumb_collection`, `dashboard_breadcrumb_item`) and two entities. They never
reference your entities, so no `resolve_target_entities`, traits or base classes are involved. Your domain does
not need to know the bundle exists.

**Keeping the domain free of the bundle**

- Render trails in templates (`breadcrumb_render()` / `breadcrumb_trail()`) and keep breadcrumb concerns out of
  your application services.
- Route parameters reach crumb URLs only as scalars from `_route_params`, or from request attributes you list in
  `param_map.attributes`. Entities resolved into request attributes are ignored.
- Domain-derived labels, such as a project name, go in a `BreadcrumbTrailBuiltEvent` subscriber that calls your
  own query port:

```php
final class ProjectCrumbLabels implements EventSubscriberInterface
{
    public function __construct(private ProjectNames $names) {} // your read-model port

    public static function getSubscribedEvents(): array
    {
        return [BreadcrumbTrailBuiltEvent::class => 'onTrail'];
    }

    public function onTrail(BreadcrumbTrailBuiltEvent $event): void
    {
        $projectId = $event->getRouteContext()?->routeParameters['projectId'] ?? null;
        if (!\is_string($projectId)) {
            return;
        }
        $view  = $event->getView();
        $nodes = array_map(
            fn (BreadcrumbNode $n) => $n->label === '{project}'
                ? new BreadcrumbNode($this->names->of($projectId), $n->url, $n->linkEnabled, $n->current, $n->icon, $n->routeParams)
                : $n,
            $view->nodes,
        );
        $event->setView(new BreadcrumbTrailView($nodes, $view->homeIcon, $view->separatorIcon, $view->classList,
            $view->classItem, $view->classSeparator, $view->classCurrent, $view->responsiveConfig,
            $view->homeIconReplacesLabel, $view->collapse));
    }
}
```

- Type-hint `BreadcrumbLoaderInterface` (2.16) when your presentation code builds trails itself.
- **Current crumb label (2.17):** the presentation layer (controller or view-model builder) calls
  `BreadcrumbCurrentLabelInterface::setCurrentLabel($view->title)` with a value it already has; application and domain
  services never need it. The interface takes plain strings, so the call needs no bundle type beyond the port. See
  [Current crumb label](#current-crumb-label-page-title).
- `BreadcrumbTrailBuiltEvent::getRouteContext()` (2.18) gives the matched route, its scalar parameters, the locale and
  the path as a `Dto\BreadcrumbRouteContext` VO (null without a request), as do `$routeName` / `$routeParameters`
  (2.16). The event's `$request` property is deprecated and leaves the event in 3.0.
- **Inline editor policy (2.18):** implement `BreadcrumbEditAccessCheckerInterface::canEditInline(BreadcrumbEditContext)`
  in your application layer; the context holds only scalars (route, parameters, locale, path, collection, user
  identifier, roles), so your policy needs no Symfony type. Users are referenced by identifier; nothing of the bundle
  touches your user entity. Covered by `tests/Integration/Kernel/DddHostInlineEditKernelTest.php` (dedicated manager,
  host entities on the host manager, policy on the new port only).
- **Dedicated entity manager (2.16):** `nowo_breadcrumb_kit.doctrine.entity_manager: breadcrumb` maps the two entities
  on that manager only (also when your default manager has `auto_mapping: true`) and makes the dashboard, the importer
  and the migration command write there. The bundle then never flushes, clears or resets your managers; a closed
  `breadcrumb` manager is recovered on the next dashboard request (FrankenPHP worker mode, no services resetter
  needed). Since 2.19.0 the bundle clears that manager at every outermost request / message / command boundary, so it
  must be dedicated to the bundle (map no host entity on it). Standard hosts leave it null: the entities stay on the
  manager that maps them.
- **Definition changes (2.16):** `BreadcrumbCollectionChangedEvent` (collection id, code, context key, deleted) fires
  once per changed collection after the commit, from the dashboard, imports or your own flushes — warm caches or feed
  an outbox from it. It follows the real transaction of the bundle's connection: a rollback (also of a savepoint)
  drops it, and after your own commit it is dispatched at the next flush or at the end of the request, command or
  message; call `BreadcrumbCacheInvalidator::dispatchPending()` right after your commit to get it at once. Breadcrumb writes are the dashboard's and the importer's own (no host command handler writes
  them), so there is no separate "host controls the transaction" mode.
- Authorisation lives in your ports: `BreadcrumbLinkAccessCheckerInterface` decides whether each crumb links,
  `BreadcrumbKitAccessCheckerInterface` guards the dashboard and `BreadcrumbEditAccessCheckerInterface` guards the
  inline editor.

**Known limitations**

- Definitions are read only from the bundle's Doctrine tables (on your manager, or on a dedicated one with
  `doctrine.entity_manager`). There is no pluggable definition source.
- FormKit and UiKit are installed as hard dependencies even if you only render trails.

## Overriding templates and translations

### Twig templates (REQ-TWIG-001)

**Registration:** `TwigPathsPass` calls **`prependPath()`** for **`templates/bundles/NowoBreadcrumbKitBundle/`** when that directory exists, then **`addPath()`** for the bundle’s **`src/Resources/views`**, so application files always win over vendor for `@NowoBreadcrumbKitBundle/...`. The native loader alias **`twig.loader.native`** is resolved (including chained aliases) before attaching method calls.

**Procedure**

1. In your application, create a file under **`templates/bundles/NowoBreadcrumbKitBundle/`** with the same **`<subpath>`** as in the bundle (see table below).
2. Copy or adapt markup from the bundle’s `src/Resources/views/<subpath>` as needed — or `{% extends '@!NowoBreadcrumbKitBundle/<subpath>' %}` and redefine only the blocks you need (dashboard pages: prefer `web_ui.templates.<page>` and the UiKit data blocks, see [Customising the dashboard](#customising-the-dashboard)).
3. Clear the Symfony cache if templates are cached (`php bin/console cache:clear`).
4. Treat a full copy as a fork: Symfony resolves `@NowoBreadcrumbKitBundle/<subpath>` to your file from now on.

**Override vs upgrade (freeze rule).** An application file at the override path always wins and will not pick up vendor changes for that path until removed or merged. A full-file override is an escape hatch: that `<subpath>` stays frozen on every `composer update` while the rest of the bundle keeps upgrading.

Prefer the upgrade-safe path, lightest first:

- **No Twig fork** — collection classes (`classList`, `classItem`, `classSeparator`, `classCurrent`), the `presentation.*` options ([home icon, hide on home](#presentation-home-icon-hide-on-home), [collapse](#collapse-on-narrow-screens)), the UiKit [theme slots of the trail](#theme-slots-of-the-trail) and the [translations](#overriding-translations-req-i18n-001).
- **Dashboard** — the UiKit theme and scaffolds, or `web_ui.templates.<page>` pointing at a template that extends `@!NowoBreadcrumbKitBundle/dashboard/...` and redefines one data block ([Customising the dashboard](#customising-the-dashboard)); the vendor page keeps upgrading underneath.
- **Surgical override** — copy only the small partial you need (`_breadcrumb_crumb.html.twig` for the crumb markup, `_breadcrumb_collapse.html.twig` for the "…" menu) instead of `breadcrumb.html.twig`; only that partial is frozen.

**Recovering upstream after a freeze:** delete (or rename aside) the application override, clear the cache (`php bin/console cache:clear`), and re-apply only the customisation you still need. Diff your copy against the new vendor file under `vendor/nowo-tech/breadcrumb-kit-bundle/src/Resources/views/` before re-copying.

**Templates you can override**

| Subpath | Purpose |
|---------|---------|
| `breadcrumb.html.twig` | Default breadcrumb markup (and optional inline-edit UI). |
| `_breadcrumb_crumb.html.twig` | Single crumb (icon, link, current page). |
| `_breadcrumb_collapse.html.twig` | "…" item + previous pages menu ([collapse on narrow screens](#collapse-on-narrow-screens)). |
| `_breadcrumb_collapse_assets.html.twig` | Nonce-stamped styles + `js/breadcrumb-collapse.js` of the collapse mode. |
| `dashboard/collection/index.html.twig` | Collections list (UiKit `page/list`). |
| `dashboard/collection/form.html.twig` | Collection create / edit (`page/form`). |
| `dashboard/collection/delete.html.twig` | No-JS delete confirmation (`page/confirm`). |
| `dashboard/item/index.html.twig` | Items of a collection (`page/list`). |
| `dashboard/item/form.html.twig` | Item create / edit (`page/form`). |
| `dashboard/item/delete.html.twig` | No-JS delete confirmation (`page/confirm`). |
| `dashboard/import.html.twig` | JSON import page (`page/form`). |
| `dashboard/_collection_form_partial.html.twig`, `_item_form_partial.html.twig`, `_import_partial.html.twig` | Forms loaded into the UiKit dialogs. |
| `dashboard/_form_dialog.html.twig`, `_dashboard_scripts.html.twig`, `_legacy_layout.html.twig` | Empty form dialog, `js/dashboard.js` tag, deprecated 1.x layout bridge. |
| `Collector/breadcrumb.html.twig` | Web Profiler / toolbar panel. |
| `Collector/_icon.svg.twig` | Profiler icon fragment. |

**Dashboard look and feel (REQ-UI-003):** the pages extend the UiKit 2.1 scaffolds; theme them once in `nowo_ui_kit` (layouts, theme slots, tokens) — see [CONFIGURATION.md](CONFIGURATION.md#look-and-feel-uikit-page-contract) and [TEMPLATES.md](TEMPLATES.md).

**Dashboard forms (FormKit):** every dashboard form type is a [FormKitBundle](https://github.com/nowo-tech/FormKitBundle) Type (`#[FormKitConfig('breadcrumb_kit')]` + `FormOptionsTrait`), including the search and delete forms (`DashboardGetSearchType`, `DashboardPostDeleteType`) rendered by the UiKit filters region and the UiKit action / confirm partials. Register `NowoFormKitBundle`; optional host `nowo_form_kit` YAML — see [CONFIGURATION.md](CONFIGURATION.md).

### Overriding translations (REQ-I18N-001)

The bundle uses the translation domain **`NowoBreadcrumbKitBundle`** for dashboard UI, forms, and validation messages. Bundle files live at `src/Resources/translations/NowoBreadcrumbKitBundle.{locale}.yaml` (bundled locales: **en**, **es**, **de**, **fr**, **it**, **nl**, **pt**).

Keys are grouped under **`dashboard`** (panel labels, buttons, pagination), **`form`** (field labels and help), and **`flash`** (success/error messages). Dashboard templates use `{% trans_default_domain 'NowoBreadcrumbKitBundle' %}` or explicit `|trans({}, 'NowoBreadcrumbKitBundle')`.

**Override bundle strings** — create or edit in your project:

`translations/NowoBreadcrumbKitBundle.{locale}.yaml`

Example (`translations/NowoBreadcrumbKitBundle.es.yaml`):

```yaml
dashboard:
  title: 'Migas de pan'
  new_collection: 'Nueva colección'
  search_placeholder: 'Buscar por código o nombre…'

form:
  breadcrumb_collection_type:
    code:
      label: 'Código de colección'
```

You only need the keys you want to change; missing keys fall back to the bundle defaults. After editing translations, clear the cache: `php bin/console cache:clear`.

**Runtime breadcrumb labels** on the public site come from **JSON translations on `BreadcrumbItem` entities** (configured via the dashboard or fixtures), not from these YAML files. YAML overrides affect the admin dashboard and form messages only.

## Theme slots of the trail

`breadcrumb_render()` (template `breadcrumb.html.twig`) is host chrome, not an admin page: it keeps its markup and
collection classes (`classList`, `classItem`, `classSeparator`, `classCurrent`) and, since 2.7, appends the host
classes and attributes of three [UiKit](https://github.com/nowo-tech/UiKitBundle) theme slots when `nowo_ui_kit.theme`
sets them:

| Slot | Element |
| --- | --- |
| `breadcrumbs` | the `<nav>` of the trail |
| `breadcrumb_link` | every crumb link (`_breadcrumb_crumb.html.twig`) |
| `breadcrumb_separator` | every separator `<li>` |

```yaml
nowo_ui_kit:
    theme:
        classes: { breadcrumbs: 'app-crumbs', breadcrumb_link: 'app-crumbs__link', breadcrumb_separator: 'app-crumbs__sep' }
        attributes: { breadcrumbs: { data-controller: crumbs } }
```

Only the host classes are added (no `nowo-ui-*` semantic or framework classes), so with no theme entry for these slots
the output is the 2.6 markup byte for byte. The UiKit page headers render this trail instead of
`PageHeader::breadcrumbs` while `nowo_ui_kit.breadcrumbs.breadcrumb_kit` is `true` (UiKit wraps it in a `<div>` with
the `breadcrumbs` slot; `nowo_ui_kit.breadcrumbs.collection` / `PageHeader::breadcrumbCollection` choose the
collection). Add trail items for your admin routes (the demo seeds them for the dashboard routes).

## Customising the dashboard

Since **2.7** the dashboard pages follow the UiKit page contract (REQ-UI-003): every page extends a UiKit scaffold and
fills data blocks only; the header, actions, filters, table, row actions, confirm dialogs, pagination, empty states and
flashes come from UiKit and its theme. Pick the lightest tool:

1. **UiKit theme, once for every bundle** — `nowo_ui_kit.theme.classes` / `attributes` / `partials` / `tokens`;
   exceptions for this bundle under `nowo_ui_kit.theme.bundles.NowoBreadcrumbKitBundle`.
2. **Scaffold overrides, once per view type** — `templates/bundles/NowoUiKitBundle/page/list.html.twig` re-skins every
   bundle list page.
3. **One page of this bundle** — `nowo_breadcrumb_kit.web_ui.templates.<page>` pointing at a template that extends
   `@!NowoBreadcrumbKitBundle/dashboard/...` and overrides a data block:

```twig
{# templates/admin/breadcrumb_items.html.twig — web_ui.templates.items_index #}
{% extends '@!NowoBreadcrumbKitBundle/dashboard/item/index.html.twig' %}
{% block nowo_ui_list_after %}<p class="{{ nowo_ui_class('muted', page.bundle) }}">Items are matched by route name.</p>{% endblock %}
```

4. **Header actions in the page-actions menu** — `nowo_breadcrumb_kit.web_ui.header_actions: page_actions` (default
   `buttons`) puts Export / Import / New / Collection styles of the collections and items lists into UiKit's square
   page-actions menu (UiKit 2.21+ split header) instead of a row of header buttons. The actions stay `View\Action`
   objects (`PageHeader::$actions`), so a host with the compact header (`nowo_ui_kit.header.compact_actions: bar`)
   renders the same list in its own page-actions menu.

Pages, view models, data blocks and dialogs: [TEMPLATES.md](TEMPLATES.md). The 1.x chrome hooks (`dashboard.classes`,
`dashboard.partials`, `bk_*` blocks, layout slots) are deprecated or removed: see
[UPGRADING.md](UPGRADING.md#template-contract).

## Data model (summary)

Breadcrumb definitions are stored with Doctrine (`BreadcrumbCollection`, `BreadcrumbItem`). Items reference a Symfony route name (or `*` when constrained by path/attributes), optional static route parameters, optional `pathPattern` (PCRE against the request path) and `matchAttributes` (JSON map of request attributes), optional `parent` for trail order (root → leaf), JSON translations per locale, and optional URL generation via `dynamicParamKeys`. See the bundle `README.md` for the conceptual model.

## Parameters named differently in the current route

A crumb normally copies its route parameters from the current route, by name. On `/projects/{projectId}/issues/{id}`
that gives the parent crumb `/projects/{id}` the **issue** id. Map the parameter on the item, in the collection JSON:

```json
{
    "routeName": "project_show",
    "label": "Project",
    "dynamicParamKeys": ["id"],
    "params": {"id": ["@projectId", "@tenantSlug", "@spaceSlug|before:--"]}
}
```

- `@name` reads the parameter `name` of the current route (`_route_params`). Empty values and values that are not a
  string or an integer count as missing.
- Request attributes are read only if you declare their names in `nowo_breadcrumb_kit.param_map.attributes`. A route
  parameter wins over a declared attribute. Editors can place a declared value in a crumb URL, where it reaches access
  logs and browser history, so declare none that hold secrets.
- A list tries each source in order, up to 16. When none has a value, the crumb behaves as without the mapping: on
  `/projects/{id}` itself it copies `id`.
- `|before:<separator>` keeps what precedes the separator (1 to 16 characters, no spaces, `,` or `|`): `p3--Team` gives
  `p3`. Without the separator in the value, the whole value is used.
- A value in `staticRouteParams` wins over the mapping.
- Names start with a letter and hold letters, digits and `_`, up to 64 characters. Attributes such as `_route` or
  `_controller` cannot be read, and parameters such as `_fragment` cannot be set.
- A value that breaks the target route's requirement gives a crumb with no link and `linkEnabled` still true, whatever
  `framework.router.strict_requirements` says, so a custom template should test `url`. So does a host variable holding anything but letters, digits, `.`, `_`
  and `-`.

The mapping is stored in the item's `dynamicParamKeys` as `target=@source,@source`, the form to use in the dashboard
textarea (`["id", "id=@projectId,@tenantSlug"]`) and in code that writes `setDynamicParamKeys()`. Import and export
convert it to and from `params`. Import reports an invalid `params` pair and drops it. In the dashboard a malformed entry
is kept as a plain name, which does nothing.

## Links the user cannot open

So that a trail never leads to a 403, name a service in `nowo_breadcrumb_kit.link_access_checker`:

```php
final readonly class PermissionLinkChecker implements BreadcrumbLinkAccessCheckerInterface
{
    public function __construct(private AuthorizationCheckerInterface $security)
    {
    }

    public function canLink(string $route, array $params): bool
    {
        return !str_starts_with($route, 'admin_') || $this->security->isGranted('ROLE_ADMIN');
    }
}
```

`false` keeps the label and drops the link, also in the collapsed "…" menu. The crumb then has a `null` URL,
`linkEnabled: false` and no route parameters; a custom template should test `url`. `$params` holds the parameters the link
was generated with, so decide on them rather than on the current request. It is asked on every trail build and only for
crumbs that would link, so not for the current page, for items with links disabled or for URLs that cannot be generated.
The bundle does not cache the answer, so do not keep a trail in a cache shared between users. A `Throwable` from the
service is logged (level `error`, class name only) and drops the link. A blank option or a service that does not
implement the interface stops the container from compiling. Keep the service stateless in worker mode. It also runs for `nowo_breadcrumb_kit:preview`, where there
is usually no user.

## Caching

When `cache.pool` points to a valid service and the pool exists in the container, `BreadcrumbLoader` caches serialized item lists per collection/context to reduce database reads. Set `pool` to `''` to disable that cache.

## Testing: breadcrumb coverage

`Nowo\BreadcrumbKitBundle\Testing\BreadcrumbRouteCoverageTrait` fails a test when a page route of the application has
no breadcrumb row, listing every missing route, and when a row names a route that does not exist or a parent that has
no row. It ships in the package (namespace `Nowo\BreadcrumbKitBundle\Testing`, normal autoload) and needs
`phpunit/phpunit` in the host's `require-dev`.

```php
<?php
// tests/Integration/BreadcrumbCoverageTest.php

declare(strict_types=1);

namespace App\Tests\Integration;

use Nowo\BreadcrumbKitBundle\Testing\BreadcrumbRouteCoverageTrait;
use Nowo\BreadcrumbKitBundle\Testing\NonPageRouteFilter;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Routing\Route;

final class BreadcrumbCoverageTest extends KernelTestCase
{
    use BreadcrumbRouteCoverageTrait;

    public function testEveryPageHasABreadcrumb(): void
    {
        $this->assertEveryPageRouteHasBreadcrumb();
    }

    // Rows: a JSON / YAML fixture. Remove this method to read the bundle tables of the test database instead.
    protected function breadcrumbCoverageFixturePath(): ?string
    {
        return \dirname(__DIR__, 2).'/fixtures/breadcrumbs.json';
    }

    // Non-pages the default rules cannot see (controllers returning a plain Response, guest pages, fragments).
    protected function breadcrumbCoverageFilter(): NonPageRouteFilter
    {
        return new NonPageRouteFilter(
            ignoredRoutes: ['app_login', 'app_invitation_accept', 'legal_*', '*_fragment'],
            ignoredPaths: ['/api/*'],
            isNonPage: static fn (string $name, Route $route): bool => str_ends_with($name, '_panel'),
        );
    }
}
```

On failure the message lists the routes to add, one per line:

```text
2 page route(s) have no breadcrumb row. Add them to /app/fixtures/breadcrumbs.json, or mark them as non-pages (route option "breadcrumb: false", NonPageRouteFilter ignoredRoutes / ignoredPaths / isNonPage):
  - app_invoice_show GET /invoices/{id}
  - app_reports ANY /reports
```

**Rows.** `breadcrumbCoverageRows()` returns a map "route name => parent route name (null for a root)". By default it
reads `breadcrumbCoverageFixturePath()` with `BreadcrumbRows::fromFile()`, or, when the path is null, the bundle tables
through `doctrine.orm.entity_manager` with `BreadcrumbRows::fromEntityManager()` (limited to
`breadcrumbCoverageCollection()` when that returns a collection code). A fixture may be the export of the dashboard or
of `nowo_breadcrumb_kit:export` (nested `children`; one collection or `collections`), or a flat list of rows naming
their parent (`{"items": [{"route": "app_items", "parent": "app_home"}]}`), in JSON or YAML. Override
`breadcrumbCoverageRows()` for any other provider. `breadcrumbCoverageChecksRows()` returning false skips the row
checks. Rows whose route is `*` (path-pattern rows) are not checked against the router.

**Which routes are pages.** `NonPageRouteFilter` skips, without requesting anything:

| Rule | Examples |
|------|----------|
| No GET among the route methods | `POST`-only form handlers |
| Name starting with `_` or path starting with `/_` | profiler, `_wdt`, error previews |
| Route option `breadcrumb: false` | `#[Route('/healthz', options: ['breadcrumb' => false])]` |
| `_format` requirement, non-HTML `_format` default, `.{…}` in the path | `/feed.{_format}` |
| Path ending with a non-HTML extension (`NonPageRouteFilter::DEFAULT_EXTENSIONS`, or `nonPageExtensions`) | `/export.csv`, `/manifest.webmanifest` |
| Symfony `RedirectController` | YAML `redirect` / `urlRedirect` routes |
| Controller return type `JsonResponse`, `RedirectResponse`, `BinaryFileResponse`, `StreamedResponse` (or a subclass); off with `inspectControllerReturnTypes: false` | JSON endpoints, downloads, signed join links that redirect |
| `ignoredRoutes` / `ignoredPaths` (exact or `fnmatch()` patterns), `isNonPage` predicate | host list |

`$filter->nonPageReason($name, $route)` tells why a route is skipped. The static assertions
(`assertBreadcrumbCoverage()`, `assertBreadcrumbRowsAreConsistent()`, `missingBreadcrumbRoutes()`) take a
`RouteCollection` and a row map and work in any PHPUnit test.

## Scrollbars

Any scrollable area a host adds around the trail (the bundle's own stylesheet and Twig assets define none, and the demo's long trail (`breadcrumb--many`) wraps onto several lines on narrow screens instead of scrolling) should use the same thin scrollbar as UiKit: 6px wide, thumb in the text colour at
28 % (45 % on hover), transparent track, no arrow buttons. Hosts restyle them **only** through the shared tokens
`--nowo-ui-scrollbar-size`, `--nowo-ui-scrollbar-thumb`, `--nowo-ui-scrollbar-thumb-hover` and
`--nowo-ui-scrollbar-track`; each has a fallback, so nothing is needed without UiKit. Do not set `scrollbar-width` or
`scrollbar-color` on these elements: on Chromium 121+ they disable the `::-webkit-scrollbar` rules (the standard
properties are only applied by the bundle where `::-webkit-scrollbar` is unsupported).
