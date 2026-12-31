# Configuration

Configuration root key: `nowo_breadcrumb_kit` (see `Nowo\BreadcrumbKitBundle\DependencyInjection\Configuration`).

## Table of contents

- [Reference](#reference)
- [Locales from a parameter or env var](#locales-from-a-parameter-or-env-var)
- [Inline edit (modal)](#inline-edit-modal)
- [Dashboard (CRUD)](#dashboard-crud)
  - [Look and feel (UiKit page contract)](#look-and-feel-uikit-page-contract)
  - [Form Kit (`nowo_form_kit`)](#form-kit-nowo_form_kit)
  - [Deprecated dashboard keys](#deprecated-dashboard-keys)
  - [Twig helper](#twig-helper)
- [Example](#example)
- [Runtime settings (REQ-RUNTIME-004)](#runtime-settings-req-runtime-004)
  - [Settings table](#settings-table)
  - [Serving them from the database](#serving-them-from-the-database)

## Reference

| Option | Type | Default | Description |
|--------|------|---------|-------------|
| `project` | `string\|null` | `null` | Optional identifier when several apps share one database. |
| `doctrine.connection` | `string` | `default` | Doctrine connection name for entity metadata. |
| `doctrine.entity_manager` | `string\|null` | `null` | **2.16.** Doctrine entity manager the breadcrumb entities are mapped on (e.g. a dedicated `breadcrumb` manager). Mapped on that manager only, also when the default manager has `auto_mapping: true` or a default metadata driver (DoctrineBundle 3.4 `auto_discover_entities`; fixed in Unreleased); the dashboard, the importer, the migration command and the recovery reset use it. Unknown manager = build error. `null` = the manager that maps the entities (unchanged). **Must name a manager dedicated to the bundle** (mapping only the breadcrumb entities): when it is not the host's default manager the bundle clears it at every outermost request / message / command boundary, so any host entity mapped on it would be detached and its unflushed changes discarded. Naming the host's default manager is allowed and never cleared. |
| `doctrine.table_prefix` | `string` | `''` | Prefix for table names (`dashboard_breadcrumb_collection`, `dashboard_breadcrumb_item`). |
| `conflict_response.status` | `null\|409\|503` | `null` | **2.23.** Status of the answer to a lock conflict of a write (deadlock, lock wait timeout, serialization failure), with `Retry-After` and `CONFLICT_001` (or `CONFLICT_002` without `Retry-After` when part was committed). `null` = `nowo_transaction_doctrine.conflict_response.status` when that bundle is registered, else 409. `503` keeps the 2.20 to 2.22 status. See [CONCURRENCY](CONCURRENCY.md). |
| `conflict_response.error_page` | `bool` | `false` | **2.23.** `true`: render the conflict through your error page (an `HttpException` with the status and `Retry-After`, no code in the body) instead of the platform answer (JSON with `code`, or the "try again" page). |
| `cache.ttl` | `int` | `60` | TTL in seconds for the PSR-6 cache of serialized breadcrumb items (0 disables TTL semantics per pool). Since 2.26 asked from the [settings port](#runtime-settings-req-runtime-004) on every cache write (clamped to 0..604800). |
| `cache.pool` | `string` | `cache.app` | PSR-6 cache pool service id. Empty string keeps the loader without a pool (no item-list cache); an id that does not exist in the container also disables the cache. Entries are deleted automatically on Doctrine writes (dashboard, import); raw SQL changes wait for `cache.ttl`. |
| `locales` | `string[]\|string` | `[]` | Supported locales for resolving labels from JSON translations on items, and the tabs of the item form's label translations (2.8; empty: FormKit's locales, i.e. `framework.enabled_locales`). A literal list, or a parameter / env var holding one (`'%app.locales%'`, `'%kernel.enabled_locales%'`, `'%env(json:APP_LOCALES)%'`); see [Locales from a parameter or env var](#locales-from-a-parameter-or-env-var). |
| `default_locale` | `string\|null` | `null` | Fallback locale; if null and `locales` is non-empty, the first locale is used. |
| `default_collection` | `string` | `default` | Collection code used when Twig helpers omit an explicit collection. |
| `presentation.home_icon` | `string\|null` | `null` | Fallback home/root icon when the collection `homeIcon` is empty (HTML, emoji, or an app-specific token such as `tabler:home` with Symfony UX Icons). |
| `presentation.home_icon_replaces_label` | `bool` | `true` | When `true` and a home icon is set, the first crumb shows the icon instead of its text label (`aria-label` keeps the label for accessibility). |
| `presentation.hide_when_single_root` | `bool` | `false` | When `true`, hides the trail on pages where the only crumb is the root item and it is the current page (typical home). Per-collection override: `responsiveConfig.hide_when_single_root` in the dashboard. |
| `presentation.collapse.enabled` | `bool` | `false` | Opt-in **collapse on narrow screens** (GitHub-style): below `breakpoint` the trail shows only a "…" menu with the previous crumbs, one separator and the current crumb. `collapse: true` is a shorthand. Off = markup identical to 2.5.0. See [USAGE](USAGE.md#collapse-on-narrow-screens). |
| `presentation.collapse.min_items` | `int` | `3` | Minimum number of crumbs (current included) before the trail collapses; `>= 2`. Shorter trails render unchanged. |
| `presentation.collapse.breakpoint` | `string\|int` | `40rem` | Width of the `.breadcrumb-kit` wrapper (container query; viewport media query fallback) below which the trail collapses. Length in `px`, `rem` or `em` (`'40rem'`, `'640px'`) or an integer (pixels). Anything else is rejected at container build. |
| `web_ui.enabled` | `bool` | `false` | When `true`, registers the dashboard (CRUD) controllers (requires `symfony/form` + `symfony/framework-bundle`; import routing as below). |
| `web_ui.path_prefix` | `string` | `/breadcrumb-kit-admin` | URL prefix of the dashboard routes (leading slash, no trailing slash). Parameter `%nowo_breadcrumb_kit.web_ui.path_prefix%` (also `%nowo_breadcrumb_kit.dashboard.path_prefix%`, kept for existing routing imports). |
| `web_ui.layout_template` | `string\|null` | `null` | Per-bundle layout of the dashboard pages; `null` = `nowo_ui_kit.layouts.admin` (UiKit page contract, REQ-UI-003). The layout must render the UiKit canonical blocks; a 1.x layout that only defines `nowo_breadcrumb_kit_content` is wrapped by a deprecated bridge (see [UPGRADING](UPGRADING.md#template-contract)). |
| `web_ui.templates.<page>` | `array<string,string>` | `{}` | Per-page template override: `collections_index`, `collection_form`, `collection_delete`, `items_index`, `item_form`, `item_delete`, `import` (see [TEMPLATES](TEMPLATES.md)). Unknown pages fail at container build. |
| `web_ui.import_max_bytes` | `int` | `2097152` | Maximum JSON upload size for the dashboard import (default 2 MiB). Since 2.26 asked from the [settings port](#runtime-settings-req-runtime-004) on every import (clamped to 1024..52428800). |
| `runtime_settings.source` | `config\|instance_settings` | `config` | **2.26 (REQ-RUNTIME-004, env-only).** Where the runtime settings come from, see [Runtime settings](#runtime-settings-req-runtime-004). |
| `web_ui.pagination.enabled` | `bool` | `true` | Paginate the collections and items lists. |
| `web_ui.pagination.per_page` | `int` | `20` | Rows per page (1–500). |
| `web_ui.header_actions` | `string` | `buttons` | `buttons`: one button per header action. `page_actions`: the header actions of the collections and items lists are items of UiKit's page-actions menu (split header, no filled primary button); a host compact header reads the same `PageHeader::$actions`. UiKit 2.21+. |
| `web_ui.dialog_sizes.collection_form` | `string` | `lg` | UiKit dialog size (`sm`, `md`, `lg`, `xl`) of the collection form dialog. |
| `web_ui.dialog_sizes.item_form` | `string` | `lg` | Dialog size of the item form dialog. |
| `web_ui.dialog_sizes.import` | `string` | `md` | Dialog size of the JSON import dialog. |
| `dashboard.*` | — | — | **Deprecated since 2.7** (removed in 3.0), see [Deprecated dashboard keys](#deprecated-dashboard-keys). |
| `link_access_checker` | `string\|null` | `null` | Optional service id implementing `BreadcrumbLinkAccessCheckerInterface`, asked per crumb that would link: `false` keeps the label and drops the link (see [USAGE](USAGE.md#links-the-user-cannot-open)). `null` = every crumb links. A blank value or a service of the wrong type stops the container from compiling. |
| `param_map.attributes` | `string[]` | `[]` | Request attributes a parameter mapping may read, besides the current route parameters (see [USAGE](USAGE.md#parameters-named-differently-in-the-current-route)). Item editors can place these values in crumb URLs: declare none that hold secrets. |
| `security.access_roles` | `string[]` | `['ROLE_ADMIN']` | User must be granted **at least one** role for dashboard routes (REQ-UI-002). Empty list disables bundle-level role checks. |
| `security.access_checker` | `string\|null` | `null` | Optional service id implementing `BreadcrumbKitAccessCheckerInterface`. `null` = built-in role checker. |
| `security.allow_unauthenticated` | `bool` | `false` | **DEV/DEMO only.** Skip SecurityBundle requirement and dashboard access subscriber. Never `true` in production. Literal value only: `%env(...)%` is refused |
| `inline_edit.query_param` | `string\|null` | `null` | When non-empty, a truthy value for this query key (`1`, `true`, `yes`, `on`) enables the optional inline editor UI in `breadcrumb_render()` (requires `web_ui.enabled`, a collection `inline_edit_access_key`, and a passing access checker). |
| `inline_edit.access_services` | `array<string,string>` | `[]` | Map of **logical keys** to **service ids** implementing `BreadcrumbEditAccessCheckerInterface` (2.18; receives a `BreadcrumbEditContext` VO: route, scalar parameters, locale, path, collection, user identifier and roles, `null` / `[]` when anonymous) or the deprecated `BreadcrumbInlineEditAccessCheckerInterface` (current `Request` and `?UserInterface`). Each collection selects one key in the dashboard. Deny by default: an unknown key, a service implementing neither interface or any answer but `true` hides the editor. |

To override dashboard or form UI strings from your application, see [USAGE.md](USAGE.md#overriding-translations-req-i18n-001) (domain `NowoBreadcrumbKitBundle`, files `translations/NowoBreadcrumbKitBundle.{locale}.yaml`).

## Locales from a parameter or env var

Keep one locale list in the host and pass it to the bundle:

```yaml
parameters:
    app.locales: ['en', 'es']

nowo_breadcrumb_kit:
    locales: '%app.locales%'            # or '%kernel.enabled_locales%' (framework.enabled_locales)
    # locales: '%env(json:APP_LOCALES)%' # APP_LOCALES='["en","es"]' (or '%env(csv:APP_LOCALES)%' with APP_LOCALES=en,es)
```

Parameters are resolved when the container is built (`nowo_breadcrumb_kit.locales` holds the resolved list). An env
var is read at runtime: the `nowo_breadcrumb_kit.locales` parameter is then dynamic, and when `default_locale` is null
the loader default is the first locale of the env value (the `nowo_breadcrumb_kit.default_locale_resolved` parameter
keeps the `en` fallback). Values are trimmed and de-duplicated; empty entries are dropped.

## Inline edit (modal)

1. Set `inline_edit.query_param` (e.g. `breadcrumb_edit`).
2. Register one or more checker services implementing `BreadcrumbEditAccessCheckerInterface` and list them under `inline_edit.access_services` (`demo_key: app.my_checker`).
3. Enable the dashboard and import its routes (see below).
4. In the collection form, choose a checker key (or leave disabled). The default `breadcrumb.html.twig` renders a button + `<dialog>` + `<iframe>` pointing at the item edit URL for the matched route (or the “new item” URL if there is no row yet).

Override `templates/bundles/NowoBreadcrumbKitBundle/breadcrumb.html.twig` in your app if you need different markup; your template receives `breadcrumb_inline_edit` with `show`, `iframe_url`, and `modal_title`.

## Dashboard (CRUD)

1. Set `web_ui.enabled: true` and choose `web_ui.path_prefix` (e.g. `/admin/breadcrumbs`).
2. Import routing in your app (outside a `/{_locale}` group if you want a single non-localized admin URL):

```yaml
# config/routes.yaml
nowo_breadcrumb_kit_dashboard:
    resource: '@NowoBreadcrumbKitBundle/Resources/config/routing/dashboard.yaml'
    type: yaml
    prefix: '%nowo_breadcrumb_kit.web_ui.path_prefix%'
```

3. **Secure the dashboard (REQ-UI-002)** — production defaults require `symfony/security-bundle` and at least one of `security.access_roles` (default `ROLE_ADMIN`):

```yaml
# config/packages/nowo_breadcrumb_kit.yaml
nowo_breadcrumb_kit:
    web_ui:
        enabled: true
        path_prefix: /admin/breadcrumbs
        # layout_template: null          # null = nowo_ui_kit.layouts.admin
    security:
        access_roles: [ROLE_ADMIN]
        # access_checker: App\Security\BreadcrumbKitAccessChecker
        allow_unauthenticated: false

# config/packages/security.yaml (host firewall layer)
security:
    access_control:
        - { path: ^/admin/breadcrumbs, roles: ROLE_ADMIN }
```

   The demo sets `security.allow_unauthenticated: true` and empty `access_roles` so the CRUD UI works without login — **never copy that into production**.

4. Forms and delete actions need **CSRF**. With `symfony/security-bundle`, this is usually automatic. Without it, enable `framework.csrf_protection: true` (see Symfony docs).

Changes made through Doctrine (dashboard, import, your own entity code) invalidate the PSR-6 item-list cache of the affected collection automatically; changes written with raw SQL wait out `cache.ttl` (or clear the pool).

### Look and feel (UiKit page contract)

Since **2.7** the dashboard pages extend the [UiKitBundle](https://github.com/nowo-tech/UiKitBundle) **2.1** page scaffolds
(REQ-UI-003): the host themes them **once** for every Nowo bundle, with no BreadcrumbKit-specific chrome config.

```yaml
nowo_ui_kit:
    css_framework: bootstrap5          # bootstrap5 | bootstrap4 | tailwind | foundation | tabler | custom | none
    layouts:
        admin: 'layouts/admin.html.twig'   # your layout or a one-file bridge rendering the canonical blocks
    breadcrumbs:
        breadcrumb_kit: true            # page headers render this bundle's trail (breadcrumb_render())
    theme:
        classes: { btn_primary: 'btn btn-moss', table: 'data-table' }
        tokens: { primary: 'var(--color-moss)' }
        bundles:
            NowoBreadcrumbKitBundle: { classes: { table: 'data-table data-table--dense' } }   # optional exception
```

- Layout: `nowo_ui_kit.layouts.admin` (UiKit default `@NowoUiKit/layout/admin.html.twig`), or `web_ui.layout_template`
  for this bundle only. It loads `nowo-ui.css` and the UiKit scripts (`nowo-ui-confirm.js`, `nowo-ui-dialog.js`); the
  pages add `js/dashboard.js` (asset package `nowo_breadcrumb_kit`) through `nowo_ui_scripts`.
- Pages, data blocks and dialogs: [TEMPLATES.md](TEMPLATES.md). Slots: UiKit `docs/THEME_SLOTS.md`.
- The bundle no longer loads any CSS framework from a CDN.
- The **front trail** (`breadcrumb_render()`, `breadcrumb.html.twig`) is host chrome, not a dashboard page: it appends
  the host classes / attributes of the UiKit slots `breadcrumbs` (the `<nav>`), `breadcrumb_link` and
  `breadcrumb_separator` from `nowo_ui_kit.theme` (2.6 markup when none are set). See [USAGE](USAGE.md#theme-slots-of-the-trail).

### Form Kit (`nowo_form_kit`)

Every dashboard form type (collection and item CRUD, import, search `DashboardGetSearchType`, delete `DashboardPostDeleteType`) is a [FormKitBundle](https://github.com/nowo-tech/FormKitBundle) Type: `#[FormKitConfig('breadcrumb_kit')]` + `FormOptionsTrait` (REQ-TWIG-005 rule 11). When FormKit is present and the host has not defined `profiles.breadcrumb_kit`, BreadcrumbKit prepends that profile (`translation_domain: NowoBreadcrumbKitBundle`, `nowo-ui-input nowo-ui-input--full` + Bootstrap field classes). FormKit `css_framework` is seeded from the deprecated `dashboard.css_framework` when set (else `bootstrap`), mapped to FormKit’s allowed set (`bootstrap` | `tailwind` | `foundation` | `none`). Host `default_profile` is not changed. To override, define the same profile key (host values are never overwritten):

```yaml
nowo_form_kit:
    profiles:
        breadcrumb_kit:
            alias: breadcrumb_kit
            translation_domain: NowoBreadcrumbKitBundle
            defaults:
                attr: { class: 'form-control' }
                row_attr: { class: 'mb-3' }
```

### Deprecated dashboard keys

The `dashboard` node is deprecated since **2.7** (every key triggers a deprecation when set) and removed in **3.0**:

| Deprecated key | Replacement | Behaviour until 3.0 |
| --- | --- | --- |
| `dashboard.enabled`, `path_prefix`, `layout_template`, `import_max_bytes`, `pagination.*` | `web_ui.*` (same names) | aliases (the `web_ui` key wins); the 1.x default `@NowoBreadcrumbKitBundle/dashboard/layout.html.twig` reads as `null` |
| `dashboard.modals.*` | `web_ui.dialog_sizes.*` | `normal` → `md`, `lg`, `xl`; `delete` has no effect (UiKit confirm dialog) |
| `dashboard.css_framework`, `dashboard.icon_set` | `nowo_ui_kit.css_framework`, `nowo_ui_kit.icon_set` | seeded into UiKit when set here and not in `nowo_ui_kit` (no longer seeded by default: both default to `bootstrap5` / `bootstrap-icons`) |
| `dashboard.classes` | `nowo_ui_kit.theme.bundles.NowoBreadcrumbKitBundle.classes` | bridged (prepended, the host's UiKit config wins), mapping in [UPGRADING](UPGRADING.md#deprecated-configuration) |
| `dashboard.partials` | `nowo_ui_kit.theme.bundles.NowoBreadcrumbKitBundle.partials` | ignored (the UiKit partial inputs differ) |
| `dashboard.ui_kit_stylesheet` | — | read only by the 1.x layout bridge |
| `dashboard.collections_view`, `row_actions_position`, `cancel_first` | — | no effect |

Twig globals `nowo_breadcrumb_kit_layout_template`, `nowo_breadcrumb_kit_css_framework`, `nowo_breadcrumb_kit_icon_set`,
`nowo_breadcrumb_kit_classes`, `nowo_breadcrumb_kit_partials`, … are deprecated (unused by the pages, removed in 3.0).

### Twig helper

`breadcrumb_kit_dashboard_collections_url()` returns the collections index URL or `null` if `web_ui.enabled` is false or the route is not registered (e.g. routing import missing). Use it in templates instead of `path('nowo_breadcrumb_kit_dashboard_collections_index')` when the dashboard is optional.

## Example

```yaml
# config/packages/nowo_breadcrumb_kit.yaml
nowo_breadcrumb_kit:
    project: null
    doctrine:
        connection: default
        entity_manager: null   # 2.16: e.g. breadcrumb (dedicated manager)
        table_prefix: ''
    cache:
        ttl: 60
        pool: cache.app
    locales: ['en', 'es']
    default_locale: 'en'
    default_collection: 'default'
    presentation:
        home_icon: null
        home_icon_replaces_label: true
        hide_when_single_root: false
        collapse:
            enabled: false
            min_items: 3
            breakpoint: '40rem'
    link_access_checker: null        # service id, BreadcrumbLinkAccessCheckerInterface
    param_map:
        attributes: []               # request attributes a mapping source may read
    web_ui:
        enabled: false
        path_prefix: /breadcrumb-kit-admin
        layout_template: null            # null = nowo_ui_kit.layouts.admin
        templates: {}                    # page => template (see TEMPLATES.md)
        import_max_bytes: 2097152
        pagination:
            enabled: true
            per_page: 20
        dialog_sizes:
            collection_form: lg
            item_form: lg
            import: md
    inline_edit:
        query_param: null
        access_services: []
```

## Runtime settings (REQ-RUNTIME-004)

Since 2.26 the two env-style settings that are not security controls are served by one port,
`Nowo\BreadcrumbKitBundle\Settings\BreadcrumbKitConfigProviderInterface::current(): BreadcrumbKitConfig`. The loader
asks it on every item-list cache write and the dashboard import controller on every import, never when the container is
built, so a value saved in the database applies to the next use without a cache clear or a worker restart (FrankenPHP
worker mode, no kernel reset). `BreadcrumbKitConfig` clamps every value to the ranges below: a provider is never
trusted. The same list is exposed in code as `BreadcrumbKitSettings::SETTINGS` / `settings()`, and
`BreadcrumbKitSettings::runtimeKeys()` lists the keys the port serves.

### Settings table

**Served by the port (may come from the database).** The key is the Instance Settings field of the `breadcrumb_kit`
section.

| Key | Configuration | Type and range | Default | Secret | Env-only |
| --- | --- | --- | --- | --- | --- |
| `cache_ttl` | `cache.ttl` | int, 0..604800 s (a stored non-integer falls back to the configured value) | `60` | no | no |
| `import_max_bytes` | `web_ui.import_max_bytes` (and the deprecated `dashboard.import_max_bytes` alias) | int, 1024..52428800 bytes (the PHP upload limits still apply) | `2097152` | no | no |

**Env-only (rule 6): read when the container is built, never from the database.** The bundle owns no secret and makes
no outbound request.

| Key | Why env-only |
| --- | --- |
| `runtime_settings.source` | selects the provider (wiring) |
| `cache.pool` | selects which service the loader gets (wiring) |
| `doctrine.*`, `project` | database wiring: connection, entity manager, table prefix |
| `conflict_response.*` | how the lock-conflict answer is wired |
| `security.*`, `link_access_checker`, `inline_edit.*` | security controls: who may use the dashboard and the inline editor |
| `web_ui.enabled`, `web_ui.path_prefix`, `web_ui.layout_template`, `web_ui.templates.*` | existence of routes and templates |
| `locales`, `default_locale`, `default_collection`, `param_map.attributes` | resolved when the container is built (locales may already be a runtime `%env()%`) |

The purely visual options (`presentation.*`, `web_ui.pagination.*`, `web_ui.header_actions`, `web_ui.dialog_sizes.*`) are
not env-style settings and stay in configuration in this release.

### Serving them from the database

- **Do nothing**: the configuration (and the `%env()%` values in it) serves the settings, exactly as in 2.25.
- **Instance Settings** (`nowo-tech/instance-settings-bundle` `^1.25` installed and enabled):

  ```yaml
  nowo_breadcrumb_kit:
      runtime_settings:
          source: instance_settings
  ```

  The `breadcrumb_kit` section appears in the settings admin (7 languages). A field left empty falls back to the
  configuration; a stored value outside its range is clamped; a store that cannot be read falls back to the
  configuration (the warning carries the exception class only). Without the bundle the build fails.
- **Your own store**: alias the port to your service (no other override is needed):

  ```yaml
  services:
      Nowo\BreadcrumbKitBundle\Settings\BreadcrumbKitConfigProviderInterface: '@App\Breadcrumb\DbBreadcrumbKitConfigProvider'
  ```

  Return a `BreadcrumbKitConfig`; the bundle clamps it again. Keep the implementation worker-safe: no memo across
  requests, or reset it on `kernel.reset`.
