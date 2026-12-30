# Feature Specification: BreadcrumbKitBundle baseline (100% code coverage)

**Feature Branch**: `001-baseline`  
**Status**: Active  
**Last updated**: 2026-12-30 (v2.26.0)

**Package**: `nowo-tech/breadcrumb-kit-bundle`  
**Configuration root**: `nowo_breadcrumb_kit`  
**Code inventory**: [`code-inventory.md`](code-inventory.md)  
**Integrator specification**: [`docs/SPEC-DRIVEN-DEVELOPMENT.md`](../../docs/SPEC-DRIVEN-DEVELOPMENT.md) (integrator docs: [installation](../../docs/INSTALLATION.md), [configuration](../../docs/CONFIGURATION.md), [usage](../../docs/USAGE.md))

---

## Summary

Database-driven **breadcrumb trails** for Symfony: route matching, i18n labels, optional links, collection-level presentation, Twig helpers, optional **admin dashboard** (CRUD + import/export), **inline edit** hooks, and Web Profiler panel.

Dashboard look-and-feel composes **UiKitBundle**; dashboard Symfony forms compose **FormKitBundle** (profile `breadcrumb_kit`). Trail resolution does not depend on host UI chrome beyond Twig.

---

## User Scenarios

### US-01 — Route-matched trail (P1)

**Given** items stored for a collection, **When** current route matches an item's route criteria, **Then** `BreadcrumbLoader` builds a `BreadcrumbTrailView` with ordered `BreadcrumbNode` entries.

### US-02 — Twig rendering (P1)

**Given** a collection code, **When** `breadcrumb()` Twig function runs, **Then** `BreadcrumbExtension` resolves URLs via `BreadcrumbUrlResolver` and renders `breadcrumb.html.twig`.

### US-03 — Dashboard CRUD (P2)

**Given** `dashboard.enabled`, **When** admin manages collections/items, **Then** dashboard controllers expose index/form routes with modal partials, UiKit macros/CSS, FormKit form types, and `dashboard.js` UX.

### US-04 — Import/export (P2)

**Given** YAML/JSON export from `BreadcrumbExporter`, **When** uploaded via `ImportExportController`, **Then** `BreadcrumbImporter` upserts collections and items.

### US-05 — Profiler & inline edit (P3)

**Given** dev environment, **When** request completes, **Then** `BreadcrumbDataCollector` records trail; inline edit context resolves via `BreadcrumbInlineEditResolver` when access checker allows.

---

## Requirements

### Bundle & config

- **FR-BUNDLE-001**: `NowoBreadcrumbKitBundle` alias `nowo_breadcrumb_kit`.
- **FR-CFG-001**: `Configuration` — project id, doctrine connection/prefix, cache TTL/pool, locales, presentation, dashboard (incl. `css_framework` / `icon_set` / pagination / modals), security, inline edit.
- **FR-CFG-002**: `BreadcrumbKitExtension` loads services, dashboard, profiler YAML; prepends Framework asset package `nowo_breadcrumb_kit`; when present, prepends UiKit defaults and FormKit profile `breadcrumb_kit` without overriding explicit host keys / `default_profile`.
- **FR-PHP-001**: Backed enums `CssFramework`, `IconSet`, `ModalSize` for closed dashboard config sets.
- **FR-DEP-001**: Composer requires `nowo-tech/ui-kit-bundle` ^2.66 and `nowo-tech/form-kit-bundle` ^2.13; Symfony floor `^7.4 || ^8.0` (aligned with FormKit).

### Domain model

- **FR-ORM-001**: `BreadcrumbCollection`, `BreadcrumbItem` entities with route/label/link metadata.
- **FR-ORM-002**: Repositories with collection-scoped queries.
- **FR-EVT-001**: `TablePrefixSubscriber` applies configurable table prefix.

### Trail resolution

- **FR-SVC-001**: `BreadcrumbLoader` — match route, build trail, cache item lists.
- **FR-SVC-002**: `BreadcrumbUrlResolver` / interface — generate crumb URLs from route params.
- **FR-SVC-003**: `BreadcrumbInlineEditResolver` + `BreadcrumbInlineEditAccessCheckerInterface`.

### Import/export

- **FR-SVC-004**: `BreadcrumbExporter`, `BreadcrumbImporter` — portable trail definitions; imports log start / success / rejected entries / failure through an optional PSR-3 logger with payload-free context (REQ-OBS-001).

### DTOs

- **FR-DTO-001**: `BreadcrumbNode`, `BreadcrumbTrailView`, `BreadcrumbInlineEditContext`.

### HTTP — dashboard

- **FR-CTRL-001**: Collection/item CRUD, index, import/export controllers; shared dashboard traits.
- **FR-SEC-002**: `CsrfProtectionPass` fails the container build when the dashboard is enabled without Symfony form CSRF protection (fail closed).
- **FR-SEC-003**: `BreadcrumbIconSanitizer` allowlists icons (text/emoji/tokens, inline SVG, simple inline HTML, never script); applied on forms, JSON import and the loader, since themes print icons with `|raw`.
- **FR-SEC-004**: `BreadcrumbPathPatternValidator` rejects `pathPattern` values that do not compile as `#…#u` or contain nested quantifiers (ReDoS) before they are stored.
- **FR-SEC-001**: Dashboard access via `security.access_roles` / optional `access_checker` / `allow_unauthenticated` (demo); `DashboardAccessSubscriber` + `DashboardSecurityPass`.

### FrankenPHP worker (kernel not reset)

- **FR-WORKER-001**: Safe under FrankenPHP worker with no kernel / `services_resetter` between requests: shared services stay stateless; closed EntityManager is replaced via `BreadcrumbEntityManagerResetter` on every main request/exception; collection/item lookups use `Query::HINT_REFRESH`; security token is ignored when the main request has no `_firewall_context`. Identity-map `clear()` between requests remains the host application's responsibility. See [`docs/FRANKENPHP-WORKER-AUDIT.md`](../../docs/FRANKENPHP-WORKER-AUDIT.md).

### Console and preview

- **FR-CLI-001**: `nowo_breadcrumb_kit:generate-migration` writes a Doctrine migration for the bundle tables (configured connection and table prefix; `--update` for new columns, `--dump` for the SQL only). See spec [`002-enhancements`](../002-enhancements/spec.md).
- **FR-CLI-002**: `nowo_breadcrumb_kit:export` writes the JSON export to stdout or `--file`; `nowo_breadcrumb_kit:import` reads it from `--file`.
- **FR-CLI-003**: `nowo_breadcrumb_kit:preview` resolves a trail for a synthetic request.
- **FR-SVC-006**: `BreadcrumbTrailPreview` builds that request and calls the loader.
- **FR-EVT-003**: `BreadcrumbTrailBuiltEvent` is dispatched by `BreadcrumbLoader` after it builds a trail; a listener may replace the view (labels, extra nodes, hidden crumbs).

### Forms

- **FR-FORM-001**: Collection/item types, dashboard search/delete/import forms.
- **FR-FORM-002**: `JsonObjectTransformer`, `JsonStringListTransformer` for JSON fields (empty/null-friendly UX; preferred over FormKit `addJsonField` where entity null semantics matter).
- **FR-FORM-004**: `BreadcrumbIconConstraint` / `BreadcrumbPathPatternConstraint` validate the editor-supplied `icon` / `homeIcon` and `pathPattern` fields on the dashboard and import forms.
- **FR-FORM-003**: CRUD form types (`BreadcrumbItemType`, `BreadcrumbCollectionType`, `ImportBreadcrumbType`) use FormKit `FormOptionsTrait` + `#[FormKitConfig('breadcrumb_kit')]`; registered as `form.type` services so `FormOptionsMerger` is injected.

### Twig & UI composition

- **FR-TWIG-001**: `BreadcrumbExtension`, dashboard globals/link extensions; `TwigPathsPass`.
- **FR-TWIG-002**: Public breadcrumb + dashboard Twig templates (overridable under host `templates/bundles/NowoBreadcrumbKitBundle/`).
- **FR-TWIG-003**: CSP — inline `<script>`/`<style>` in bundle templates emit `nonce` from request attribute `csp_nonce` when set; no inline event handlers (enforced by `InlineBlocksDeclareNonceTest`).
- **FR-TWIG-004**: Admin chrome hooks — `dashboard.classes` / `dashboard.partials` / layout slot blocks / `@!NowoBreadcrumbKitBundle` namespace (spec [`003-admin-chrome-hooks`](../003-admin-chrome-hooks/spec.md), v2.4.0).
- **FR-TWIG-005**: Collapse on narrow screens — opt-in `presentation.collapse` / `responsiveConfig.collapse`, "…" disclosure + previous pages menu, nonce-stamped container-query styles, `js/breadcrumb-collapse.js` (spec [`004-collapse-narrow`](../004-collapse-narrow/spec.md), v2.6.0).
- **FR-UI-001**: Dashboard markup imports `@NowoUiKitBundle/macros/ui.html.twig` and loads `asset('css/nowo-ui.css', 'nowo_ui_kit')`; `dashboard.js` remains on package `nowo_breadcrumb_kit` (REQ-UI-001-kit). Child templates must not nest/replace layout `nowo_ui_styles` / `nowo_ui_scripts` / content wrappers in a way that drops CDN or modal DOM.
- **FR-UI-002**: Dashboard pages are built on the UiKit page contract (REQ-UI-003): `DashboardPages` builds the view models, per-page templates (`web_ui.templates.<page>`) and the layout override (`web_ui.layout_template`), with collection/item delete confirmation pages and the shared form dialog; `DashboardChrome` bridges 1.x `dashboard.classes` into UiKit theme slots (deprecated since 2.7).

### Profiler

- **FR-PROF-001**: `BreadcrumbDataCollector` + collector Twig views.
- **FR-PROF-002**: `BreadcrumbProfilerRecorder`; polyfill for template-aware collector.

### DI

- **FR-DI-001**: Core `services.yaml` (incl. Form `form.type` resource), dashboard/profiler service files.
- **FR-DI-002**: `BreadcrumbInlineEditAccessLocatorPass`.

### Assets & i18n

- **FR-ASSET-001**: `dashboard.js` for modal CRUD UX (bootstrap and non-bootstrap / custom stacks).
- **FR-ASSET-002**: Named Symfony asset package `nowo_breadcrumb_kit` (`base_path` `/bundles/nowobreadcrumbkit`).
- **FR-I18N-001**: Seven locale translation files (`en`, `es`, `de`, `fr`, `it`, `nl`, `pt`); form labels stay under `form.breadcrumb_*` in domain `NowoBreadcrumbKitBundle`.

---

### Additions 2.13–2.20

- **FR-ARCH-001**: Framework-free host path (REQ-ARCH-001): `BreadcrumbLoaderInterface` is the public trail contract; `BreadcrumbRouteContext` / `BreadcrumbEditContext` VOs built by the stateless `BreadcrumbRequestContextFactory`; `BreadcrumbEditAccessCheckerInterface` is the VO-typed successor of the inline-edit checker (2.18).
- **FR-SEC-005**: Optional `link_access_checker` (`BreadcrumbLinkAccessCheckerInterface`) decides whether a crumb links to its page; `LinkAccessCheckerPass` refuses to compile when the configured service does not implement the interface.
- **FR-EVT-002**: `BreadcrumbCollectionChangedEvent` is dispatched once per changed collection **after** the real commit of the bundle connection: `AfterCommitMiddleware` (+ driver / connection, attached by `AfterCommitMiddlewarePass` only to the bundle's connection) reports transactions to `TransactionObserverInterface` observers; `BreadcrumbChangeOutbox` buffers events per transaction and drops them on rollback (2.16).
- **FR-ORM-003**: Dedicated entity manager support: `BreadcrumbEntityManagerPass` maps the bundle entities only on the configured manager and registers `ExcludedEntityNamespaceDriver` on every other manager, so host managers never see (or flush) breadcrumb entities.
- **FR-SVC-005**: `BreadcrumbParamMap` maps per-item route parameters from differently named parameters of the current route.
- **FR-TEST-001**: Host test helpers under `Testing/`: `BreadcrumbRouteCoverageTrait` asserts every page route has a breadcrumb row and every row names an existing route; `BreadcrumbRows` reads rows as `route => parent`; `NonPageRouteFilter` decides which routes are HTML pages.

### Additions 2.23–2.24

- **FR-UI-003**: `HeaderActionsPlacement` (`web_ui.header_actions`) places the header actions of the dashboard lists (New, Export, Import, Config) (2.24).
- **FR-WORKER-002**: `ConflictResponsePass` wires the conflict answer of `StorageFailureSubscriber` once every extension is loaded: 409 with `CONFLICT_001/002` and `X-Conflict-Code` through the transaction-doctrine responder (2.23, REQ-RUNTIME-003).
- **FR-I18N-002**: Seven `validators.<locale>.yaml` catalogues carry the constraint messages (validators domain, REQ-I18N-003) for the same locales as FR-I18N-001.
- **FR-RT-001** (2.26, REQ-RUNTIME-004): one port, `Settings\BreadcrumbKitConfigProviderInterface::current(): BreadcrumbKitConfig`, supplies the env-style settings (`cache.ttl`, `web_ui.import_max_bytes`); `BreadcrumbKitConfig` clamps every value to its range and `BreadcrumbKitSettings::SETTINGS` lists the declared keys (the table in `docs/CONFIGURATION.md`).
- **FR-RT-002** (2.26): `ConfiguredBreadcrumbKitConfigProvider` is the default (bundle configuration and `%env()%` values, the 2.25 behaviour); `runtime_settings.source: instance_settings` selects `InstanceSettingsBreadcrumbKitConfigProvider` over the `breadcrumb_kit` Instance Settings section (`BreadcrumbKitRuntimeSettingsSection`), an empty field falling back to the configuration. Values are read on every use.

## Key entities

- **`BreadcrumbCollection`**: a named set of breadcrumb items with shared presentation options.
- **`BreadcrumbItem`**: one crumb; it matches a route name (with optional path and request attributes) and a static parameter subset, and its parent links give the trail order.
- **`BreadcrumbTrailView`** and **`BreadcrumbNode`**: the resolved trail that Twig renders.

## Assumptions

- The host application uses Symfony routing and Doctrine ORM and creates the bundle tables.
- The host application protects the dashboard path with its own authentication.

## Success Criteria

- **SC-001**: **143/143** production files under `src/` mapped in [`code-inventory.md`](code-inventory.md).
- **SC-002**: Config keys match `docs/CONFIGURATION.md` (incl. UiKit / FormKit prepend notes).
- **SC-003**: QA/CI green (`make release-check` / PHPUnit / PHPStan / coverage floor).
- **SC-004**: Hosts registering the dashboard can resolve UiKit macros/CSS and FormKit profile `breadcrumb_kit` without forking BreadcrumbKit form PHP for basic field chrome.

---

## Explicit non-goals

- Dashboard authentication / firewall (host app; protect `dashboard.path_prefix`).
- External-only URLs without Symfony route backing.
- Owning UiKit CSS/macros or FormKit merger implementation inside this package.

---

## Validation

`composer qa` / `make release-check`, PHPUnit, PHPStan, inventory row audit (`find src -type f | wc -l` ↔ summary total).
