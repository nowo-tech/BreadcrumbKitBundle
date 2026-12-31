# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Table of contents

- [[Unreleased]](#unreleased)
- [[2.26.1] - 2026-12-31](#2261---2026-12-31)
- [[2.26.0] - 2026-12-14](#2260---2026-12-14)
- [[2.25.2] - 2026-12-13](#2252---2026-12-13)
- [[2.25.1] - 2026-11-22](#2251---2026-11-22)
- [[2.25.0] - 2026-11-22](#2250---2026-11-22)
- [[2.24.0] - 2026-11-22](#2240---2026-11-22)
- [[2.23.1] - 2026-11-21](#2231---2026-11-21)
- [[2.23.0] - 2026-11-18](#2230---2026-11-18)
- [[2.22.0] - 2026-11-18](#2220---2026-11-18)
- [[2.21.0] - 2026-11-17](#2210---2026-11-17)
- [[2.20.0] - 2026-11-15](#2200---2026-11-15)
- [[2.19.1] - 2026-11-13](#2191---2026-11-13)
- [[2.19.0] - 2026-11-12](#2190---2026-11-12)
- [[2.18.0] - 2026-11-11](#2180---2026-11-11)
- [[2.17.0] - 2026-11-11](#2170---2026-11-11)
- [[2.16.0] - 2026-11-11](#2160---2026-11-11)
- [[2.15.0] - 2026-11-07](#2150---2026-11-07)
- [[2.14.1] - 2026-11-07](#2141---2026-11-07)
- [[2.14.0] - 2026-11-06](#2140---2026-11-06)
- [[2.13.0] - 2026-10-31](#2130---2026-10-31)
- [[2.12.3] - 2026-10-31](#2123---2026-10-31)
- [[2.12.2] - 2026-10-30](#2122---2026-10-30)
- [[2.12.1] - 2026-10-30](#2121---2026-10-30)
- [[2.12.0] - 2026-10-28](#2120---2026-10-28)
- [[2.11.0] - 2026-10-28](#2110---2026-10-28)
- [[2.10.0] - 2026-10-28](#2100---2026-10-28)
- [[2.9.0] - 2026-10-20](#290---2026-10-20)
- [[2.8.0] - 2026-10-19](#280---2026-10-19)
- [[2.7.2] - 2026-10-18](#272---2026-10-18)
- [[2.7.1] - 2026-10-18](#271---2026-10-18)
- [[2.7.0] - 2026-10-18](#270---2026-10-18)
- [[2.6.0] - 2026-10-16](#260---2026-10-16)
- [[2.5.0] - 2026-10-13](#250---2026-10-13)
- [[2.4.1] - 2026-10-13](#241---2026-10-13)
- [[2.4.0] - 2026-10-13](#240---2026-10-13)
- [[2.3.2] - 2026-10-09](#232---2026-10-09)
- [[2.3.1] - 2026-10-09](#231---2026-10-09)
- [[2.3.0] - 2026-10-07](#230---2026-10-07)
- [[2.2.0] - 2026-09-28](#220---2026-09-28)
- [[2.1.9] - 2026-09-27](#219---2026-09-27)
- [[2.1.8] - 2026-09-24](#218---2026-09-24)
- [[2.1.7] - 2026-08-24](#217---2026-08-24)
- [[2.1.6] - 2026-08-20](#216---2026-08-20)
- [[2.1.5] - 2026-08-19](#215---2026-08-19)
- [[2.1.4] - 2026-08-19](#214---2026-08-19)
- [[2.1.3] - 2026-08-04](#213---2026-08-04)
- [[2.1.2] - 2026-08-04](#212---2026-08-04)
- [[2.1.1] - 2026-08-04](#211---2026-08-04)
- [[2.1.0] - 2026-08-04](#210---2026-08-04)
- [[2.0.14] - 2026-08-04](#2014---2026-08-04)
- [[2.0.13] - 2026-08-04](#2013---2026-08-04)
- [[2.0.12] - 2026-08-01](#2012---2026-08-01)
- [[2.0.11] - 2026-07-30](#2011---2026-07-30)
- [[2.0.10] - 2026-07-30](#2010---2026-07-30)
- [[2.0.9] - 2026-07-29](#209---2026-07-29)
- [[2.0.8] - 2026-07-28](#208---2026-07-28)
- [[2.0.7] - 2026-07-27](#207---2026-07-27)
- [[2.0.6] - 2026-07-27](#206---2026-07-27)
- [[2.0.5] - 2026-07-23](#205---2026-07-23)
- [[2.0.4] - 2026-07-23](#204---2026-07-23)
- [[2.0.3] - 2026-07-22](#203---2026-07-22)
- [[2.0.2] - 2026-07-16](#202---2026-07-16)
- [[2.0.1] - 2026-07-05](#201---2026-07-05)
- [[2.0.0] - 2026-07-05](#200---2026-07-05)
- [[1.2.1] - 2026-07-03](#121---2026-07-03)
- [[1.2.0] - 2026-07-03](#120---2026-07-03)
- [[1.1.0] - 2026-07-03](#110---2026-07-03)
- [[1.0.0] - 2026-07-03](#100---2026-07-03)

## [Unreleased]

## [2.26.1] - 2026-12-31

### Fixed

- **`security.allow_unauthenticated` takes a literal value.** It is read while the container is built, so the value of an
  environment variable (`%env(bool:NAME)%`) was not taken into account. The build now stops with a message that names the
  option. A literal, or a `%parameter%` that holds a literal, works as before. See [UPGRADING](UPGRADING.md#to-2261).

## [2.26.0] - 2026-12-14

### Added

- Runtime settings through a provider port (REQ-RUNTIME-004): `Nowo\BreadcrumbKitBundle\Settings\BreadcrumbKitConfigProviderInterface::current(): BreadcrumbKitConfig`
  serves `cache.ttl` and `web_ui.import_max_bytes`. `BreadcrumbLoader` asks it on every item-list cache write and the
  dashboard import controller on every import, so a value saved in the database applies to the next use without a cache
  clear or a worker restart. `BreadcrumbKitConfig` clamps every value (`cache.ttl` 0..604800, `import_max_bytes`
  1024..52428800).
- `ConfiguredBreadcrumbKitConfigProvider` (default: the bundle configuration, the 2.25 behaviour) and, with the new
  env-only `runtime_settings.source: instance_settings`, `InstanceSettingsBreadcrumbKitConfigProvider` and the
  `breadcrumb_kit` Instance Settings section (7 languages). A host can alias the port to its own provider instead.
- `BreadcrumbKitSettings::SETTINGS` / `settings()` / `runtimeKeys()`: every env-style setting with its type, default,
  secret flag and env-only flag; docs/CONFIGURATION.md has the same table.
- `conflict` with `nowo-tech/instance-settings-bundle` < 1.25 and a `suggest` entry for it.
- `BreadcrumbLoader` and `ImportExportController` take an optional trailing `?BreadcrumbKitConfigProviderInterface
  $settings` constructor argument; without it the constructor values apply as before (no BC break).

### Fixed

- Tests: CI is green again with symfony/routing 7.4.26 / 8.1.x / 8.2.1 and PHPStan 2.4. Since symfony/routing 7.4.26
  (symfony/routing@44ab021) the URL generator follows an alias `x.<locale>` only when its target has that `_locale`
  default, as the locale copies Symfony registers for localized routes do; the test fixture is now such a route, and a
  new test covers an alias to a route of no locale (refused when either route refuses the value). No runtime change:
  the resolver checks every route the generator may use and builds the URL with the host's own generator. The kernel
  test keeps its kernel in a local variable instead of an `assert()` that PHPStan 2.4 reports as redundant and PHPStan
  2.3 still needs, and a test names a controller with `::class` (Rector 2.9.4).

## [2.25.2] - 2026-12-13

### Changed

- Dependency updates (2026-12) and the code/test fixes the new tool versions require; no runtime change.
- PHP 8.6: `composer.json` allows PHP below 8.7 (was below 8.6). CI adds a forward-compatibility workflow with a
  PHP 8.6 cell and a Symfony 8.2 cell (stable Symfony 8.2.0).
- Dev: Igor 0.11 (REQ-CS-008) — `BreadcrumbTrailBuiltEvent::$request` is a per-dispatch event, never a shared service; documented `@igor-ignore` (false positive). `igor-php/igor-php` accepts `^0.11.0` (supersedes #120).
- CI: new `release-gates` job in `.github/workflows/ci.yml` runs the `make release-check` gates (`rector-dry`, `validate-phpdoc`, `validate-translations`, `check-twig-extra`) on every full-mode push and PR, so they no longer fail only at release time. CI only, no bundle change.
- `rector.php` skips `FunctionFirstClassCallableRector` for `tests/Support/CommandFunctionOverrides.php` (written reason in the file: the namespaced `file_get_contents()` override would call itself). Test support only, no bundle change.
- Demo: Symfony 8.2.

## [2.25.1] - 2026-11-22

### Changed

- **Form actions order (UiKit 2.66.1, owner decision 2026-11-22):** the full-page forms (collection, item, import) get
  their actions row from the UiKit form scaffold, which follows `theme.form_actions_order`: from UiKit 2.66.1 the primary
  first, then Cancel (the 2.24 order), unless the host sets `form_actions_order: cancel_first`. The dialog fragments
  (`_collection_form_partial`, `_item_form_partial`, `_import_partial`) are dialogs and keep Cancel first
  (`bk_form_cancel`, then `bk_form_submit`), as in 2.25.0. Still `nowo-tech/ui-kit-bundle` **^2.66**.
- Tests: the full-page forms are checked against the stub theme's configured order instead of a hard-coded Cancel
  first (green on UiKit 2.66.0 and 2.66.1); the dialog fragments stay checked Cancel first.

## [2.25.0] - 2026-11-22

### Changed

- **Form actions order (Beacon UX-017):** every form puts Cancel first, then the primary on the right, like the UiKit
  dialogs. The collection, item and import dialog fragments (`_collection_form_partial`, `_item_form_partial`,
  `_import_partial`) render `bk_form_cancel` before `bk_form_submit` (both blocks kept; Cancel carries
  `data-nowo-ui-form-cancel`, the row `data-nowo-ui-form-actions="cancel_first"`). The full pages (import, new / edit
  collection, new / edit item) get the order from the UiKit form scaffold. Requires `nowo-tech/ui-kit-bundle`
  **^2.66** (was ^2.5.1). Hosts that override `bk_form_actions` keep their own order. The page contract test checks
  the order (`formActionsOrderChecked()`).

## [2.24.0] - 2026-11-22

### Added

- `web_ui.header_actions` (`buttons` | `page_actions`, default `buttons`): with `page_actions` the header actions of the collections and items lists (Export, Import, New, Collection styles) are UiKit `View\Action` items of the square page-actions menu (the page header uses UiKit's split layout and no action stays a filled primary button), instead of a row of header buttons. The actions keep their kind, target and dialog opener, and `PageHeader::$actions` is the same list a host compact header reads for its own page-actions menu. With the UiKit compact header and `nowo_ui_kit.header.compact_actions: bar` the option is a no-op for placement: UiKit leaves `header.actions` out of the page and the host fills its top-bar menu from `page.header.actions`, so no second page-actions menu is rendered. Needs UiKit 2.21+ (an older UiKit keeps the buttons). Nothing changes with the default. `Nowo\BreadcrumbKitBundle\Dashboard\HeaderActionsPlacement`, constructor argument `DashboardPages::$headerActions`.

## [2.23.1] - 2026-11-21

### Fixed

- Untranslated strings in the de/es/fr/it/nl/pt catalogues (Responsive, Path pattern, Request attributes labels; es/nl demo titles). A new `TranslationCatalogueTest` fails on missing keys and on non-en values identical to English of any length unless allow-listed per locale (brands, loanwords, cognates); the short labels (titles, buttons, filters, headings) are translated too.
- Demo: `demo/symfony8/composer.lock` now installs nowo-tech/transaction-doctrine 1.6.0. The lock of 2.23.0 resolved nowo-tech/transaction-doctrine 1.1.0, which the bundle already required (^1.5): the demo installs from its lock, so it failed with class not found (`ConflictResponsePolicy`). The bundle's composer.json constraint was already right; hosts are not affected.

### Changed

- Demo: aligned with UiKit. The demo CSS (`demo-breadcrumb.css`, including the scrolling `breadcrumb--many` trail) is gone; the trail, the inline-edit dialog and the jump links use UiKit classes (`nowo-ui-breadcrumbs`, `nowo-ui-dialog`, `nowo-ui-toolbar`, `nowo-ui-list`).
- Docs: `USAGE.md` (Scrollbars) and `DEMO-FRANKENPHP.md` describe the demo's long trail as wrapping, not scrolling.
- CI: new `deps-floor` job. It checks that the demo lock installs every nowo-tech requirement of the bundle (`.scripts/check-demo-lock.py`), then downgrades nowo-tech/transaction-* to the lowest versions composer.json allows (`composer update 'nowo-tech/transaction-*' --prefer-lowest`) and runs PHPStan and the unit and integration suites there, so a call to a newer API than the constraint allows fails the pull request.
- Demo: `make update-bundle` runs `composer update nowo-tech/breadcrumb-kit-bundle -w`, so the bundle's new or raised requirements reach the demo lock too.
- Requires `nowo-tech/transaction-doctrine` ^1.8.1 (fixes GHSA-9wh3-m3m5-jffx and GHSA-65w2-9r4h-848g).
- Demo: runs in UiKit's demo platform shell (`@NowoUiKit/demo_platform/layout.html.twig`, UiKit ^2.60): the demo declares itself in `templates/base.html.twig` (every example of the trail is an aside item in sections, locale pills from the shell), the trail is the first section card of each page, the demo's own header, aside markup and brand are gone, a demo-platform e2e spec checks the layout rules, the drawer and axe, and the README screenshots no longer show the Symfony toolbar.

## [2.23.0] - 2026-11-18

### Added

- `docs/CONCURRENCY.md` (REQ-RUNTIME-003): write paths, conflict codes, host options, residual risks.
- `nowo_breadcrumb_kit.conflict_response.status` (`null`, `409`, `503`) and `conflict_response.error_page`: the status and
  the rendering of the lock conflict answer. `null` follows `nowo_transaction_doctrine.conflict_response` when that bundle
  is registered, else 409.
- Load readiness on MariaDB 11.4 (DBAL 4 and DBAL 3) next to MySQL 8.4 and PostgreSQL 16; a `mariadb` service in
  `docker-compose.yml`.
- Tests of the conflict mapping (`CONFLICT_001`, `CONFLICT_002`, 409 / 503, error page mode, wiring) and of the
  committed-then-conflict case of a multi-collection import.

### Changed

- A lock conflict of a bundle write (deadlock, lock wait timeout, serialization failure) answers **409** + `Retry-After` +
  `CONFLICT_001` instead of 503, and **409** without `Retry-After` + `CONFLICT_002` when part of the request was
  committed (a later collection of a multi-collection import). The answer is the one of nowo-tech/transaction-doctrine
  1.5: JSON `{"error", "code", "message"}` for JSON, XHR and `/api/` requests, else the "try again" page. Set
  `conflict_response.status: 503` (and `error_page: true` for the previous body) to keep the 2.20 to 2.22 answer.
- Requires `nowo-tech/transaction-doctrine` `^1.5` (was `^1.1`).
- `docs/HIGH-LOAD.md` links to `docs/CONCURRENCY.md`.

### Fixed

- A unique-key violation is no longer answered 409 by `StorageFailureSubscriber`: it is not a lock conflict. The forms and
  the importer already resolve the one expected "only one" race (collection code + context key); any other violation is a
  real error.

## [2.22.0] - 2026-11-18

### Added

- `BreadcrumbTrailView::withNodes()`, `withNode()` and `mapNodes()` and `BreadcrumbNode::withLabel()`: immutable
  copies that change only nodes or a label and keep every other property, so listeners no longer rebuild the view
  with all 10 constructor arguments (requested by Symfony Beacon, ARCH-1117-10). No ancestor-label provider tag was
  added: `BreadcrumbTrailBuiltEvent` already covers it.

## [2.21.0] - 2026-11-17

### Added

- `make test-with-db` / `make test-coverage-with-db` run the real-server suite (`tests/Database`) against MySQL and PostgreSQL services of the root `docker-compose.yml` (REQ-TEST-005); the dev image now ships `pdo_mysql` and `pdo_pgsql`.
- Tests for the dashboard controllers, console commands, repositories, dashboard form types and Twig helpers (real kernel + SQLite); the PHPUnit coverage exclusions for them are removed and the gate stays at 100 % lines (REQ-TEST-003).

### Fixed

- A blank required dashboard field (collection `code`, item `routeName`) answered HTTP 500 because `null` reached a `string` setter before `NotBlank` ran; both fields now use `empty_data: ''`, so validation runs and the form answers 422 with the error message.
- `nowo_breadcrumb_kit:generate-migration --update` no longer hard-codes the `path_pattern` / `match_attributes` column names; they are resolved from the Doctrine metadata, so they follow the host's naming strategy (tested with the default and the underscore strategies).
- Constraint messages (icon, path pattern, route name not blank, import file required / `.mime`) rendered as raw keys because the validator looks them up in the `validators` domain; they now live in `validators.<locale>.yaml` for all seven shipped locales under the `nowo_breadcrumb_kit.` prefix (for example `nowo_breadcrumb_kit.form.icon.invalid`, REQ-I18N-003), `.scripts/validate-translations.php` checks that domain too, and the icon and path-pattern callbacks no longer force the bundle translation domain (which left them raw in the 2.20.0 candidate); tests assert the rendered English texts and all seven locales. Hosts that overrode these messages must move the override, see UPGRADING.
- `nowo_breadcrumb_kit:generate-migration --update` builds its `ALTER TABLE ... ADD` column names with the ORM quote strategy, like SchemaTool: a column the mapping marks as quoted (a reserved word) is quoted, every other column stays unquoted so PostgreSQL folds it the way the ORM queries it (tested on SQLite and, in the database suite, on MySQL and PostgreSQL).
- `symfony/mime` moves from `require-dev` to `require`: the import form's `File` constraint guesses the MIME type at runtime.

### Documentation

- Spec Kit baseline: `specs/001-baseline/code-inventory.md` maps all 128 tracked `src/` files (2.13–2.20 additions) and `spec.md` gains FR-ARCH-001, FR-SEC-005, FR-EVT-002, FR-ORM-003, FR-SVC-005 and FR-TEST-001 (REQ-SPECKIT-001/003).
- `docs/SPEC-DRIVEN-DEVELOPMENT.md`: "GitHub Spec Kit" summary, contributor step for the baseline, links to `SPEC-KIT.md` (REQ-SPECKIT-002).
- `docs/PSR.md`: PSR-3 Logger is **Adopted** (injected `LoggerInterface`) (REQ-CS-007).
- Demo: GitHub link uses the PascalCase repository slug (REQ-DOCS-014).

## [2.20.0] - 2026-11-15

### Added

- High load readiness (Beacon spec 239), see [HIGH-LOAD.md](HIGH-LOAD.md). Every bundle write (dashboard CRUD, import) runs
  on the bundle's own runner `nowo_breadcrumb_kit.transaction_runner` (`BreadcrumbTransactionRunner`, on
  nowo-tech/transaction-doctrine, implementing nowo-tech/transaction-contract): one transaction per unit (a savepoint inside
  the application's), the manager flushed inside it, nothing left open after a failure, never the application's runner.
  Own manager (`doctrine.entity_manager` not the default): driven by transaction-doctrine's ORM runner. Shared manager (the
  default): connection-level unit; after a failure only breadcrumb rows are forgotten, and the manager is closed when the
  failed unit had flushed the application's own changes (they were rolled back, Doctrine would keep them as written).
- `StorageFailureSubscriber`: `503` with `Retry-After` for `TransientStorageFailure` / deadlock / lock wait, and `409` for a
  unique key conflict, on the bundle's routes only.
- The dashboard locks the collection row (`SELECT ... FOR UPDATE`) before writing an item, editing or deleting a collection;
  a collection or item deleted meanwhile answers 404, a parent deleted, moved or made a descendant meanwhile answers 409.
- Import: the collection key is claimed with a plain `INSERT` in a savepoint (the unique key arbitrates between two
  imports without a failed flush), the collection row is locked before its items are read, and the unit is replayed after a
  deadlock or lock wait (outermost transaction only).
- New translation key `import.error.collection_key_conflict` (en, es, de, fr, it, nl, pt).
- `nowo-tech/transaction-contract ^1.0`, `nowo-tech/transaction-doctrine ^1.1` and an explicit `doctrine/dbal ^3.8.2 || ^4.0`
  requirement; `nowo-tech/phpstan-frankenphp ^1.4` with its load rules on.
- CI job `Load readiness`: MySQL 8.4 and PostgreSQL 16 on DBAL 4 and DBAL 3 (lock wait, two processes, import races).

### Fixed

- **doctrine/dbal 3:** the driver connection of the after-commit middleware (2.16) declared `exec(): int|string`, a fatal
  error when the container built the Doctrine connection on doctrine/dbal 3 (`exec()` returns `int` there). Hosts on
  doctrine/dbal 3 could not boot 2.16-2.19. The middleware now builds `AfterCommitConnectionDbal3` on doctrine/dbal 3.
- Two imports (`replace`) of one collection no longer leave two item trees, two imports creating one collection no longer
  fail with a unique violation, and a lock wait or deadlock in an import no longer answers a raw driver error (which closed
  the manager and, after a deadlock inside the nested flush, left the connection nested).
- A cache entry read between a flush and its commit is dropped again after the commit; a cache backend failure no longer
  fails (or rolls back) the write.
- An import that created a collection without items announced no `BreadcrumbCollectionChangedEvent`.
- Audit QR: inside a transaction of the application (MySQL `REPEATABLE READ`) a `replace` import read the old items from
  the snapshot and could leave two trees, and the parent / cycle check could store a cycle: both now use locking reads.
  An import locked the collection of its key hint without checking the key again (a collection renamed meanwhile was
  overwritten, or a raw unique violation closed the manager): the key is re-checked after the lock. A failed item unit on
  the shared manager left the item in the initialised `items` of its collection, and the next flush inserted a copy: such a
  collection is forgotten with it. The shared (application) manager is no longer replaced in the middle of a request (the
  exception listener and the duplicate-key answer did, which could silently drop rows the rollback had undone): it stays
  closed until the next main request. A closed shared manager no longer makes the import replay into the refusal.
- `BreadcrumbCollectionRepository::findOneByCodeAndContextKey()` compares the keys with `===` after the read and has no
  `LIMIT` before it (a case-folding or PAD SPACE collation could answer a look-alike key).

### Changed

- docs: demo screenshots regenerated on the UiKit base style
- demo: opt into UiKit 2.51 `nowo_ui_kit.base_stylesheet`, use `nowo-ui-header__nav` for the masthead nav, screenshots regenerated with the themed shell

## [2.19.1] - 2026-11-13

### Fixed

- DoctrineBundle 3.4: bundle entities resolved to the default manager when a dedicated manager is configured.
  DoctrineBundle 3.4 `auto_discover_entities` (on by default for a manager without `mappings` and `auto_mapping`, with
  Symfony 7.3+ and doctrine/orm 3.6+) gives that manager's metadata driver chain a default attribute driver, which
  claims every `#[ORM\Entity]` class. With `doctrine.entity_manager` set, `getManagerForClass()` then answered the
  host's default manager, and the breadcrumb repositories queried its database ("no such table"). The compiler pass
  now also registers a driver that maps nothing for the breadcrumb entity namespace on every other manager
  (`ExcludedEntityNamespaceDriver`, only the public `addDriver()` of the `doctrine.orm.<manager>_metadata_driver`
  chain), so the entities resolve to the configured manager on DoctrineBundle 2.x, 3.3 and 3.4+. Affected in practice:
  2.16.0 to 2.19.0 (every release with `doctrine.entity_manager`; all allow `doctrine/doctrine-bundle` `^3.0`) with
  DoctrineBundle 3.4.0 or later.

### Changed

- Demo uses the UiKit base style (REQ-DEMO-014)

### Documentation

- Worker mode wording (audit NX, D1/D2): a second MAIN request handled in-process from a controller DOES clear the own
  manager (only commands, and requests / messages run from a command or a handler, keep the outer unit);
  `doctrine.entity_manager` must name a manager dedicated to the bundle. CHANGELOG 2.19.0, UPGRADING "To 2.19.0",
  CONFIGURATION, USAGE and the subscriber docblock corrected. No code change.

### Fixed

- **Unit boundary tracker: per-worker message depth, request stack (audit NX CR1–CR3).** The tracker kept one
  process-wide "message in flight" flag and judged a main request outermost without looking at other main requests.
  A Messenger worker run in-process inside a message handler ended the outer message, so the inner worker's messages
  and a main request handled later by the outer handler cleared the outer unit (CR1); a main request handled
  in-process inside another main request cleared the outer one (CR2); a message skipped by a
  `WorkerMessageReceivedEvent` listener (`shouldHandle(false)`) stayed in flight until the worker stopped (CR3). It now
  keeps a stack of the running workers (`WorkerStartedEvent` / `WorkerRunningEvent` / `WorkerStoppedEvent`), each with
  its own message, and a stack of the main requests in flight, popped by their own `kernel.finish_request` /
  `kernel.terminate` (unbalanced events heal); a skipped message ends with its received event or at its worker's next
  `WorkerRunningEvent`. Message boundaries clear only outside another message. No configuration change.
  This supersedes the 2.19.0 / UPGRADING note: a second MAIN request handled in-process from a controller no longer
  clears the own manager at its start (nor, since audit OB, at its in-process `kernel.terminate`).
- **Unit boundary tracker: aborted worker runs, skip read, nested terminate (audit OB).** A Messenger run aborted by an
  exception thrown out of `Worker::run()` (a throwing received, handled or running listener) left its worker "in
  flight", so inside a long-running command every later worker's messages stopped clearing (OB-M1) and the worker stack
  grew with every aborted run (OB-L1); the tracker now holds weak references to the worker and to the received event of
  the message in flight, and drops a run as soon as either is gone. The `shouldHandle(false)` read at the end of a
  received event no longer ends an outer message when a listener already ended the skipped one (OB-L2). The
  `kernel.terminate` of a main request handled in-process inside another one no longer clears the outer request nor
  resets the tracker (OB-L3). Note: in hosts with Messenger, DoctrineBundle's own subscriber clears every manager after
  each message, so a worker run inside a handler keeps the bundle's pending events and memos, not the identity map.
  Audit OB2-L1: a main request also drops the requests left in flight when the oldest one is not the kernel's main
  request (host code left the `RequestStack` unbalanced, then a request threw out of `HttpKernel::handle()`), so the
  next requests keep clearing instead of never clearing again for the rest of the worker's life.

## [2.19.0] - 2026-11-12

Target version: **2.19.0** (minor, no configuration, schema or template change). See
[UPGRADING](UPGRADING.md#to-2190).

### Fixed

- **Worker mode (REQ-RUNTIME-002 rule 4, FrankenPHP with kernel reset false):** the bundle's own entity manager
  (`doctrine.entity_manager`, 2.16) was never `clear()`ed, so every collection and item loaded by a trail, the
  dashboard or an import stayed managed for the life of the worker (identity map growth, entities from one unit of
  work visible in the next). New `Worker\BreadcrumbOwnEntityManagerSubscriber` clears that manager (or recreates it
  when a failed flush closed it) at the OUTERMOST unit-of-work boundaries: main `kernel.request` / `kernel.terminate`,
  Messenger message received / handled / failed, outermost console command start / terminate. A command run
  in-process inside another unit, and a request or message run from a command or a handler, never clear the outer
  unit's manager (a second main request handled in-process from a controller does; see UPGRADING).
- Registered only when `doctrine.entity_manager` names a manager that is not the host's default manager. Without the
  option, or when it names the host default, nothing changes: the bundle never clears a host manager (rule 7).

### Added

- `Worker\UnitOfWorkBoundaries` (internal): the process-lifetime tracker of running requests, messages and commands
  from PageBuilderKitBundle 1.15.1 (audits NL2, NL2-v, R1, NR-b). It changes state at `PHP_INT_MAX`: console frames
  keyed by Command and input that save and restore the message / request state, failing frames dropped before any
  flag write, main-request counter reset at a top-level `kernel.terminate`, `WorkerMessageSkipEvent` ends a message.
- `tests/Integration/Worker/WorkerKeptAliveKernelTest`: one kept-alive kernel, no services resetter, 1,000 requests
  alternating two users with different link access, fresh collection data every request, no managed entity after each
  request, the host manager's pending insert untouched, memory growth below 4 MB; plus probes for throwing console /
  Messenger / `kernel.exception` listeners, self-recursive and unknown nested commands.

## [2.18.0] - 2026-11-11

Target version: **2.18.0** (minor, no configuration, schema or template change). See
[UPGRADING](UPGRADING.md#to-2180).

### Added

- **Framework-free inline-edit port** (REQ-ARCH-001 rule 3): `Contract\BreadcrumbEditAccessCheckerInterface::canEditInline(Dto\BreadcrumbEditContext)`.
  The context VO carries the route name, scalar route parameters, locale, path, collection code, context key, user
  identifier and roles; no Symfony type. Registered under `inline_edit.access_services` like the legacy checker. A
  service implementing both interfaces is asked through the new port only. The user is the same one the legacy port
  received (firewall user of the current request; anonymous, no firewall or no Security give `null` / `[]`), so a
  policy ported 1:1 gives the same decision (equivalence tests in `BreadcrumbInlineEditResolverTest`).
- `BreadcrumbTrailBuiltEvent::getRouteContext()`: route, scalar parameters, locale and path as a
  `Dto\BreadcrumbRouteContext` VO (null without a request).
- DDD host kernel test `DddHostInlineEditKernelTest`: dedicated manager, host entities on the host manager, policy on
  the new port only, plus a kept-alive kernel loop (600 checks, three identities alternating, no services resetter,
  memory margin 2 MB).
- Docs: "Standard Symfony host" section in USAGE, inline-edit policy in the DDD section; README links both.

### Deprecated

- `Contract\BreadcrumbInlineEditAccessCheckerInterface` (`Request` + `?UserInterface`): implement
  `BreadcrumbEditAccessCheckerInterface` instead. Still honoured; using it triggers a deprecation. Removed in 3.0.
- `BreadcrumbTrailBuiltEvent::$request`: read `getRouteContext()` (or `$routeName` / `$routeParameters`). Removed in
  3.0.

### Changed

- Inline editor: deny by default is explicit, only a strict `true` from the checker shows it (both ports).
- Demo checkers moved to the new port. USAGE "Known limitations" no longer claims there is no change event or that the
  tables must share your manager (both changed in 2.16).

## [2.17.0] - 2026-11-11

Target version: **2.17.0** (minor, no configuration or schema change). See [UPGRADING](UPGRADING.md#unreleased).

### Added

- **Dynamic label of the current crumb** (Beacon request: a Wiki page showed "Page" instead of its title). Twig
  `{% do breadcrumb_current_label(page.title) %}` (at the top of a child template it runs before the layout renders
  the trail, in either block order) and PHP `Service\BreadcrumbCurrentLabelInterface::setCurrentLabel()` for
  controllers and view-model builders (standard and DDD hosts). Only the last crumb of a matched trail changes, before
  `BreadcrumbTrailBuiltEvent`. Escaped by the bundle templates; normalised to one line of at most 255 characters, with
  bidi and zero-width characters removed; a label that is not valid UTF-8 is ignored. Optional translation: a domain (and parameters) or a `TranslatableInterface`. See
  [USAGE](USAGE.md#current-crumb-label-page-title).
- The label is request-scoped and worker-safe without `kernel.reset`: cleared at main request start / exception /
  terminate, console command start / end and Messenger message received / handled / failed, and ignored once its main
  request is no longer current. Kernel test with one booted kernel serving many requests and a console command.
- The label is scoped to its trail (audit MF-M1): only trails built for the route (and scalar route parameters) of the
  request that set it, and only when the matched item names that route (generic `*` items keep their labels);
  optional `collection` / `contextKey` restriction. Fragments of other pages keep their labels.
- `Service\BreadcrumbCurrentLabelProviderInterface`: read port the loader is typed on, scalars only
  (`currentLabelFor(string $routeName, array $routeParams, string $collectionCode, string $contextKey, ?string $locale)`;
  the write port stays `BreadcrumbCurrentLabelInterface`).
- A call outside a routed request (command, message, `controller()` fragment) is a no-op and keeps the page's label;
  only a blank label clears it. One slot per request: a routed fragment that sets a label replaces the page's.
- `symfony/translation-contracts` (`^3.0`) is now a direct requirement (already installed through Symfony).

## [2.16.0] - 2026-11-11

Real `entity_manager` option, collection-changed event dispatched only after commit, and a loader interface. See [UPGRADING](https://github.com/nowo-tech/BreadcrumbKitBundle/blob/v2.16.0/docs/UPGRADING.md#to-2160).

### Added

- **`doctrine.entity_manager`** option: map the breadcrumb entities on a dedicated Doctrine entity manager only (also
  when the default manager has `auto_mapping: true`). The dashboard controllers, the importer, the migration command
  and the closed-manager recovery use it; an unknown manager fails the build. Default `null`: unchanged.
- **`BreadcrumbCollectionChangedEvent`** (collection id, code, context key, deleted flag): once per changed collection,
  after the **real** commit — dashboard CRUD, imports and any custom flush. A DBAL middleware on the bundle's connection
  feeds a per-transaction outbox (the PageBuilderKit / InstanceSettings design): events of a flush inside a
  transaction wait for the outermost commit (the host's or the importer's), a rollback — also of a savepoint — drops
  them, and a flush that threw announces nothing. Committed events are dispatched at the next safe point where DBAL
  reports no open transaction: after a flush, `BreadcrumbCacheInvalidator::dispatchPending()`, and the end of the
  request / command / message. A listener failure after the commit is logged; the other listeners still run.
- **`BreadcrumbLoaderInterface`** (`loadTrailView()`), aliased to `BreadcrumbLoader`.
- `BreadcrumbTrailBuiltEvent::$routeName` and `$routeParameters` (scalars of `_route` / `_route_params`; `$request`
  stays).
- Kernel tests for a standard host, two managers with `auto_mapping`, a host without `default_entity_manager`, an
  unknown manager and the recovery of the bundle manager only.

### Changed

- The dashboard controllers, `BreadcrumbImporter` and `nowo_breadcrumb_kit:generate-migration` get the manager of the
  breadcrumb entities (`nowo_breadcrumb_kit.entity_manager`) instead of the autowired default `EntityManagerInterface`
  (the same manager in a standard host).

### Documentation

- USAGE: new section "Using it from a DDD / hexagonal application" (where the bundle sits in a hexagonal host, the ports, events and DTOs to build an anti-corruption layer on, and the known limitations).

## [2.15.0] - 2026-11-07

### Changed

- **Collapse menu motion:** opens and closes on UiKit's `--nowo-ui-motion-small*`, `--nowo-ui-motion-lift` and easing tokens (own fallbacks: 150 ms in, 110 ms out, 4 px lift). `js/breadcrumb-collapse.js` waits for the fade before `details.open = false`, with a timer if `transitionend` never fires, and also takes the "…" toggle's own close. Without JavaScript the menu still works, and closes at once. Reduced motion keeps an 80 ms fade with no movement; `html[data-motion="full"]` keeps the full effect. No `!important`. Focus goes where it did.
- **Turbo:** running fades finish on `turbo:before-cache`, so that a cached page never holds a half-closed surface. Collapse menu: audit finding HW-L4.

## [2.14.1] - 2026-11-07

### Fixed

- The route check reads every route the generator may use: an alias or an unrelated route called `x.en` beside `x` could pass the check while the generator used the other one (`//evil.test#.example.test/al` under `strict_requirements: null`). See [UPGRADING](UPGRADING.md#to-2141).
- A scalar `_locale` that is not a string (`5`, `true`) finds the same locale copy of a route as the generator.
- An array `_locale` gives a crumb with no link instead of a `TypeError`: the resolver catches `Throwable` around URL generation.

### Security

- Audit status of these fixes (Appendix HD, HD-I15 to HD-I17, 2026-11-07, `7ecae34`): **Pass (good) / Low**, no open Critical, High or Medium. See [SECURITY](SECURITY.md).

## [2.14.0] - 2026-11-06

### Added

- **`link_access_checker`** (default `null`): service id implementing the new `Contract\BreadcrumbLinkAccessCheckerInterface` (`canLink(string $route, array $params): bool`), asked per crumb that would link; `false` keeps the label and drops the link. Hosts no longer need to decorate `BreadcrumbUrlResolverInterface` for this. See [USAGE](USAGE.md#links-the-user-cannot-open).
- **Per-item parameter mapping**: an item can take a route parameter from a differently named parameter of the current route, with `params: {id: '@projectId'}` in the collection JSON. A list tries several sources in order and `|before:<separator>` keeps what precedes a separator. Stored inside `dynamicParamKeys` as `id=@projectId`, so there is **no schema change**. See [USAGE](USAGE.md#parameters-named-differently-in-the-current-route).
- Import reports invalid `params` pairs with the new message `import.error.params_rejected`.
- **`param_map.attributes`** (default `[]`): request attributes a mapping source may read. By default sources read only the current route parameters.

### Fixed

- `BreadcrumbUrlResolver` checks route requirements and host variables whatever `framework.router.strict_requirements` says. Under `null`, the production recipe, a value breaking a requirement produced a link, and a value in a host variable could produce an off-site link (`//evil.test#.example.test/t`). This includes a localized route named by its base name. Also in 2.13.0 and earlier. See [UPGRADING](UPGRADING.md#to-2140).

### Security

- Audit status of both additions (Appendix HD, 2026-11-06): audited at `c769e8c`, fixes re-verified at `47f44d9`: **Pass (good) / Low**, no open Critical, High or Medium. See [SECURITY](SECURITY.md).

## [2.13.0] - 2026-10-31

Testing: BreadcrumbRouteCoverageTrait asserts every GET page route has a breadcrumb row (configurable non-page filter, DB or fixture rows). See [UPGRADING](UPGRADING.md#to-2130).

### Added

- **Breadcrumb coverage test helper:** `Nowo\BreadcrumbKitBundle\Testing\BreadcrumbRouteCoverageTrait` asserts that every page route has a breadcrumb row (failure lists the missing routes) and that every row names an existing route and parent. Rows come from the bundle tables or a JSON / YAML fixture (`BreadcrumbRows`: export shape or flat `route` / `parent` rows); `NonPageRouteFilter` skips non-pages (non-GET, `_`-internal, `breadcrumb: false` option, format routes, file extensions, `RedirectController`, JSON / redirect / file / streamed controller return types) plus host route / path patterns and a predicate. See [USAGE](USAGE.md#testing-breadcrumb-coverage). `phpunit/phpunit` is only needed in the host's `require-dev`.

## [2.12.3] - 2026-10-31

Twig templates pass twig-cs-fixer (formatting only, rendered HTML unchanged); twig lint in CI and release-check. See [UPGRADING](UPGRADING.md#to-2123).

### Fixed

- **Twig lint clean:** the 11 pre-existing `twig-cs-fixer` errors (hash brace spacing, `include` tag → `include()` function) are fixed with byte-identical rendered HTML; `make release-check` and CI now run `composer twig:lint`.

## [2.12.2] - 2026-10-30

Post-delete form type is a FormKit type (REQ-TWIG-005 rule 11, no markup change). See [UPGRADING](UPGRADING.md#to-2122).

### Changed

- **All page form types are FormKit Types (REQ-TWIG-005 rule 11):** `DashboardPostDeleteType` (row delete confirm) now carries `#[FormKitConfig('breadcrumb_kit')]` + `FormOptionsTrait` like the other dashboard forms. It stays unnamed with the root fields `_token` and `confirm`, the per-row `csrf_token_id` and the same markup. A unit test asserts every `src/Form/**/*Type.php` is bound to the `breadcrumb_kit` profile.

## [2.12.1] - 2026-10-30

Bundle routes are opt-in again: controllers are no longer autoconfigured, so a host's routing.controllers import does not expose them (REQ-SF-004 rule 7). See [UPGRADING](UPGRADING.md#to-2121).

### Fixed

- **Dashboard routes are opt-in again (REQ-SF-004 rule 7).** On Symfony >= 7.3 autoconfiguration tagged the dashboard
  controllers (`#[Route]`) with `routing.controller`, so a host's default `config/routes.yaml`
  (`controllers: { resource: routing.controllers }`) registered them without importing `routing/dashboard.yaml`, at
  the host root (`/collections`, …) instead of under `web_ui.path_prefix`. The controllers are no longer autoconfigured
  (explicit `controller.service_arguments` + `container.service_subscriber` tags); access is still checked by the
  dashboard access subscriber.

## [2.12.0] - 2026-10-28

Security: item pathPattern is validated on save (no uncompilable or catastrophic-backtracking patterns). See [UPGRADING](UPGRADING.md#to-2120).

### Security

- **Item `pathPattern` is validated on save.** The editor-supplied PCRE body is compiled as `#…#u` on every request
  that reaches the matcher, but was only length-checked. A catastrophic-backtracking pattern such as `^/(a+)+$`
  burned CPU up to PCRE's backtrack limit per request (denial of service by a dashboard user). The dashboard form now
  rejects patterns that do not compile or use nested quantifiers (`form.breadcrumb_item.path_pattern.invalid`), and the
  JSON import leaves them empty and reports `import.error.path_pattern_rejected` (`BreadcrumbPathPatternValidator`).

## [2.11.0] - 2026-10-28

Security: breadcrumb icons are sanitized (stored XSS through item icon / collection homeIcon). See [UPGRADING](UPGRADING.md#to-2110).

### Security

- **Stored XSS through breadcrumb icons.** The item `icon` and the collection `homeIcon` are printed with `|raw` on
  every page that renders a trail, but were stored without sanitizing (dashboard form and JSON import). A dashboard
  user could store `<img src=x onerror=…>` and run script in the session of every visitor and admin viewing the
  trail. Default `security.access_roles: [ROLE_ADMIN]` keeps this to trusted users; hosts that delegate the dashboard
  to editors were exposed. Icons now go through `BreadcrumbIconSanitizer` (allowlist: text/emoji/tokens, inline
  SVG, simple inline HTML such as `<i class="bi bi-house"></i>`; no event handlers, scripts or external links):
  - the dashboard forms reject unsafe values (`form.icon.invalid`);
  - the JSON import stores them as empty and reports `import.error.icon_rejected`;
  - the loader re-sanitizes stored values before rendering, so rows saved by older versions cannot render script.
  The configured `presentation.home_icon` (application config) is still trusted and printed as is.
- The PSR-6 item cache key prefix changed (`nowo_breadcrumb_kit.items.v2.`) so trails cached by older versions are
  rebuilt with sanitized icons.

## [2.10.0] - 2026-10-28

Security: the admin UI refuses to compile without form CSRF protection (CsrfProtectionPass, fail closed). See [UPGRADING](UPGRADING.md#to-2100).

### Security

- CSRF fails closed: new `CsrfProtectionPass` makes the container refuse to compile when the dashboard (`web_ui.enabled: true`) is on and form CSRF protection is unavailable (`security.csrf.token_manager` or `form.type_extension.csrf` missing, or `framework.form.csrf_protection: false`). Before, item / collection delete (`DashboardPostDeleteType` declares its own `csrf_token_id`), the CRUD forms and the JSON import accepted tokenless cross-site POSTs in that configuration. See [UPGRADING](UPGRADING.md#unreleased) and [SECURITY](SECURITY.md#threat-model).

### Changed

- Documentation: the USAGE collapse screenshot is now a WebP re-captured from the demo by Playwright (`docs/images/usage/breadcrumb-collapse.webp`, phone width, menu open); the legacy `docs/images/breadcrumb-collapse.png` is removed. `make -C demo/symfony8 demo-screenshots` refreshes it with the README set, and CONTRIBUTING documents `test-e2e` / `demo-screenshots` (REQ-DEMO-013).
- Documentation: USAGE states the Twig override freeze rule, the upgrade-safe alternatives (collection classes, `presentation.*`, UiKit theme slots, `web_ui.templates.<page>` with `@!NowoBreadcrumbKitBundle`, single partials) and how to recover upstream templates after a freeze (REQ-TWIG-001).

## [2.9.0] - 2026-10-20

Wave-2 REQ compliance: import logging, PHPStan without baseline, raw-form gate, Symfony 7.4/8.1 CI matrix and tooling. See [UPGRADING](UPGRADING.md#to-290).

### Added

- `BreadcrumbImporter` logs import start / success (info), rejected entries (warning) and failures (error) with structured, payload-free context through an optional `Psr\Log\LoggerInterface` (CLI `nowo_breadcrumb_kit:import` and dashboard import) (REQ-OBS-001).
- `make check-no-raw-html-form` (in `release-check`) and `.scripts/validate-translations.php` (key parity across the 7 locales, also in CI) (REQ-MAKE-002/004).
- CI `quality` job: PHPStan, Igor and translation parity on every push / PR (REQ-CS-005/006/008).

### Changed

- Dashboard dialog partials (`_import_partial`, `_item_form_partial`, `_collection_form_partial`) no longer print a raw hidden `_modal` input; the import controller still accepts it from 1.x integrations (REQ-TWIG-005).
- PHP-CS-Fixer imports global classes (`global_namespace_import`), so `src/` no longer uses leading-backslash class names (REQ-CS-001).
- PHPStan runs without baseline (removed the empty `phpstan-baseline.neon`); the kernel tests no longer swap global error handlers (`symfony/runtime` in require-dev keeps FrameworkBundle from registering them) (REQ-CS-005/006).
- CI: Symfony matrix 7.4 / 8.1 with every `symfony/*` package pinned to the cell minor (7.0 was below the supported range; 8.0 is end of maintenance); coverage job on Symfony 7.4 (REQ-SF-002).
- Makefile `help` in canonical block order with `igor`; `release-check` in REQ-MAKE-002 order; Rector capped at 2 parallel workers (REQ-MAKE-001/002).
- `.scripts/check-no-cursor-coauthor.sh` accepts git worktrees (REQ-GIT-001).
- Dependencies refreshed (Composer and pnpm/npm lock files of the bundle and its demos, campaign 2026-10-19).
- `.php-cs-fixer.dist.php`: `new ParallelConfig(2)` (REQ-CS-001).
- Documentation: wave-1 REQ compliance — README documentation list order (Demo section moved out of Documentation), CONTRIBUTING Cursor Agent settings and post-release-commit trailer check, canonical issue templates, PascalCase GitHub links, doc TOCs, Spec Kit inventory refresh (92/92).

## [2.8.0] - 2026-10-19

Item label translations as FormKit locale tabs (TranslatableMapType) instead of a JSON textarea; labels of other locales kept. See [UPGRADING](UPGRADING.md#to-280).

### Changed

- **Item label translations as locale tabs**: the raw JSON textarea of the item form (`translations`) is a FormKit
  `TranslatableMapType` (one text field per locale, rendered as UiKit locale tabs in the page and the dialog). Tabs
  come from `nowo_breadcrumb_kit.locales` (empty: the FormKit locales, i.e. `framework.enabled_locales`), the default
  tab from `default_locale`. Labels of locales that are not tabs are kept on save and listed in the field help; an
  emptied tab removes its label; no labels at all is stored as `null` as before. Each label is limited to 512
  characters (error on its tab).
- `BreadcrumbItemType` takes `$locales` and `$defaultLocale` constructor arguments (wired by the extension).
- Demo locked to FormKit 2.13 / UiKit 2.5; README screenshot of the item dialog re-captured with the label tabs.
- Requires `nowo-tech/form-kit-bundle` **^2.13** (was ^2.0) and `nowo-tech/ui-kit-bundle` **^2.5.1** (was ^2.2).

### Added

- Translation key `form.breadcrumb_item.translations.help_other_locales`; `translations.label` / `.help` reworded
  (no more JSON example) in every shipped locale.

## [2.7.2] - 2026-10-18

Locale lists accept %parameters% and env vars (no compile error with a parameter). See [UPGRADING](UPGRADING.md#to-272).

### Fixed

- `locales` given as a container parameter or env var (`'%app.locales%'`, `'%kernel.enabled_locales%'`,
  `'%env(json:APP_LOCALES)%'`) no longer breaks the container build ("Expected array, but got string"): `prepend()`
  processed the whole raw host config, where the parameter is still a string (and `kernel.enabled_locales` is not
  defined yet), and the node only accepted a literal list. `prepend()` now reads only the deprecated `dashboard.*` keys,
  `locales` accepts a list or a parameter / env placeholder, and an env var is read at runtime (the first locale
  becomes the loader default when `default_locale` is null). See [CONFIGURATION](CONFIGURATION.md#locales-from-a-parameter-or-env-var).

## [2.7.1] - 2026-10-18

Requires UiKit ^2.2 (breadcrumbs modes); dashboard search and item placeholders translated once. See [UPGRADING](UPGRADING.md#to-271).

### Changed

- Requires `nowo-tech/ui-kit-bundle` **^2.2** (default-theme polish: table header hierarchy, striped rows, filter row
  on a grid, subtle badges, muted help text in the dialogs). See [UPGRADING](UPGRADING.md#unreleased).
- Dashboard form dialogs are UiKit 2.2 remote dialogs: the New / Edit / Collection styles actions carry
  `Action::dialogId` and the full-page form URL (`data-nowo-ui-dialog-src`), `js/nowo-ui-dialog.js` fetches the form
  (the controllers answer an `X-Requested-With` GET, as well as `?_partial=1`, with the form partial) and
  `js/dashboard.js` only shows the loading text, sets the dialog title from the form and keeps submit-once. On a failed
  request the opener now navigates to the full-page form (was: an error text in the dialog).
- Dashboard page headers set `PageHeader::breadcrumbsMode` `auto` (`DashboardPages::BREADCRUMBS_MODE`): the
  BreadcrumbKit trail configured for the dashboard routes, else the dashboard's own trail (UiKit 2.2 falls back to it
  when the kit trail is empty).

### Removed

- The "← Collections" / "← Items" header actions of the collection form, item form, items list and import pages
  (2.7 workaround for a missing way back): the page-header trail is always there with UiKit 2.2.

### Deprecated

- `DashboardPages::dialogOpener()` (the `data-bk-dialog-url` / `?_partial=1` opener attributes): use
  `Action::$dialogId` with the form URL. `js/dashboard.js` still loads such openers until 3.0.

### Fixed

- **Missing / double translations (profiler):** the dashboard search placeholder was translated by the controllers and
  by the page model (`FilterField`), then looked up again by the form theme in `messages`. `DashboardGetSearchType`
  now uses the `NowoBreadcrumbKitBundle` domain and `search_placeholder` is the key `dashboard.search_placeholder`,
  translated once by the theme (no `FilterField` placeholder). The item form's literal placeholders are catalogue keys
  (`form.breadcrumb_item.route_name.placeholder` = `app_product_show`, `form.breadcrumb_item.path_pattern.placeholder`
  = `^/shop/.+`, 7 locales); the parent choices (item labels) and the inline-edit access keys are not translated
  (`choice_translation_domain: false`). A contract test renders every dashboard page with a `DataCollectorTranslator`
  and asserts no missing message.

### Demo

- The host layout prints the UiKit runtimes through the UiKit `scripts` partial (the hand-kept list lacked `modal`,
  `tabs` and `theme`).

## [2.7.0] - 2026-10-18

Dashboard pages on the UiKit 2.1 standard page contract (REQ-UI-003): list, form and confirm scaffolds, UiKit dialogs with no-JS fallbacks, front trail theme slots; dashboard deletes work again; deprecated `dashboard.*` keys mapped to `web_ui.*`. See [UPGRADING](UPGRADING.md#to-270).

Standard page contract (REQ-UI-003) on **UiKit 2.1** — minor: the 2.x configuration keeps working (deprecated aliases,
theme bridge); the dashboard markup changes (see [UPGRADING](UPGRADING.md#template-contract)).

### Added

- Dashboard pages on the UiKit scaffolds: collections and items lists (`page/list`), collection / item / import forms
  (`page/form`), no-JS delete confirmation pages (`page/confirm`, `GET` of the delete routes, `Action::fallbackHref`).
  View models built by `Nowo\BreadcrumbKitBundle\Dashboard\DashboardPages`; [TEMPLATES.md](TEMPLATES.md).
- Canonical configuration `web_ui.enabled`, `web_ui.path_prefix`, `web_ui.layout_template` (default `null` = UiKit
  layout), `web_ui.templates.<page>`, `web_ui.import_max_bytes`, `web_ui.pagination`, `web_ui.dialog_sizes`;
  parameters `%nowo_breadcrumb_kit.web_ui.path_prefix%` / `.web_ui.enabled`.
- Forms open in framework-free UiKit dialogs (`js/dashboard.js` loads `?_partial=1` into them); the import dialog
  renders its form inline. Edit pages get a danger zone (delete through the UiKit confirm contract).
- The front trail (`breadcrumb_render()`) appends the host classes / attributes of the UiKit theme slots `breadcrumbs`,
  `breadcrumb_link`, `breadcrumb_separator` (2.6 markup when none are set); tests cover UiKit page headers rendering the
  trail (`nowo_ui_kit.breadcrumbs.breadcrumb_kit`).
- Page contract test (`PageContractTestCase`, 13 fixtures + partials), BC tests for the deprecated keys and the theme
  bridge; demo on the UiKit host layout with Playwright e2e and WebP screenshots (`docs/images/demo/`).
- Translation keys `dashboard.back_items`, `dashboard.empty_collections_search` (7 locales).

### Changed

- Requires `nowo-tech/ui-kit-bundle` **^2.1** (was ^1.4).
- Header, actions, filters, table, row actions, pagination, empty states, flashes and confirm dialogs come from UiKit and
  its theme; invalid form submissions from a dialog render the full-page form (HTTP 422) instead of a bare fragment.
- Deletes after a confirmation redirect to the list (the referer only when it is that list).
- FormKit profile `breadcrumb_kit` fields get `nowo-ui-input--full`; JSON fields use `nowo-ui-code` instead of the
  Bootstrap `font-monospace` utility; the search field has no FormKit label.
- `nowo_ui_kit.css_framework` / `icon_set` are seeded only from an explicit (deprecated) `dashboard.css_framework` /
  `icon_set` (the UiKit defaults are the same as the former BreadcrumbKit ones).

### Deprecated

- The `dashboard` configuration node: `enabled`, `path_prefix`, `layout_template`, `import_max_bytes`, `pagination`,
  `modals` → `web_ui.*`; `css_framework`, `icon_set` → `nowo_ui_kit`; `classes` → bridged into
  `nowo_ui_kit.theme.bundles.NowoBreadcrumbKitBundle`; `partials`, `ui_kit_stylesheet`, `collections_view`,
  `row_actions_position`, `cancel_first` → no effect. Removed in 3.0.
- `Nowo\BreadcrumbKitBundle\Dashboard\DashboardChrome`, `Twig\BreadcrumbKitDashboardGlobalsExtension` (Twig globals
  `nowo_breadcrumb_kit_*`), 1.x layouts that only define `nowo_breadcrumb_kit_content` (wrapped by
  `dashboard/_legacy_layout.html.twig`).

### Removed

- `dashboard/layout.html.twig` (4-framework CDN switch), `dashboard/base.html.twig`, `dashboard/_pagination.html.twig`,
  `dashboard/_modal_shell.html.twig`, `dashboard/_dashboard_modals.html.twig`, `dashboard/_icons.html.twig`, the
  `bk_*` page blocks and the layout slot contract (`bk_page_actions_in_layout`, `bk_page_title_in_layout`).

### Fixed

- Dashboard deletes: the unnamed CSRF-only delete form was never submitted (Symfony ignores the token when it looks for
  submitted fields), so deletes redirected without deleting; `DashboardPostDeleteType` now carries a hidden `confirm`
  field.

## [2.6.0] - 2026-10-16

### Added

- **Collapse on narrow screens** (opt-in, spec [`004-collapse-narrow`](../specs/004-collapse-narrow/spec.md)): GitHub-style trail on phones. Below a width breakpoint the trail shows a "…" button, one separator and the current crumb (one line, ellipsis); the "…" button opens a dropdown with every previous crumb (same labels, icons and links; non-link crumbs as text). Above the breakpoint the trail is unchanged. See [USAGE](USAGE.md#collapse-on-narrow-screens).
  - Global config `presentation.collapse` (`enabled` false, `min_items` 3, `breakpoint` `40rem`; `collapse: true` shorthand; invalid breakpoints and `min_items` < 2 rejected at container build).
  - Per collection `responsiveConfig.collapse`: `true` / `false` or `{ "enabled", "min_items", "breakpoint" }` merged key by key over the global value (invalid stored values are ignored).
  - Markup: `data-breadcrumb-collapse` on `.breadcrumb-kit`, `li.breadcrumb-collapse` before the last separator with a `<details>` / `<summary>` disclosure (`aria-label` "Show previous pages", visible "…") and `ol.breadcrumb-collapse__menu[role=list]`. Normal items stay in the DOM.
  - Nonce-stamped styles: container query on the wrapper (`@container breadcrumb-kit`) with a viewport media query fallback, `--breadcrumb-kit-collapse-*` theming tokens with system-colour (light / dark) fallbacks, reduced-motion aware.
  - `js/breadcrumb-collapse.js` (external, `defer`, no inline handlers): Escape closes and returns focus to "…", outside click and choosing a link close. Works without JavaScript.
  - Overridable partials `_breadcrumb_collapse.html.twig` and `_breadcrumb_collapse_assets.html.twig`; `BreadcrumbCollapse` DTO, `BreadcrumbTrailView::$collapse` and `isCollapsible()` (Twig `trail.collapsible`).
  - Translations `breadcrumb.collapse.toggle` / `breadcrumb.collapse.menu` in en, es, de, fr, it, nl, pt.
- Demo: the `default` collection enables the collapse below `40rem` (try `/en/demo/deep/s1/s2/s3/s4/s5/s6` at phone width).

### Unchanged

- With the option off (default), or for trails shorter than `min_items`, `breadcrumb.html.twig` renders byte-identical HTML to 2.5.0 (tested against the 2.5.0 template).

## [2.5.0] - 2026-10-13

### Fixed

- The PSR-6 item-list cache (`cache.pool`, default `cache.app`) is now actually used: the pool was never injected because the extension looked it up on the isolated container used during `load()`. A pool id that does not exist still disables the cache.
- Cached item lists are invalidated when collections or items are created, updated, moved, deleted or imported through Doctrine (dashboard CRUD, `import`), so trails no longer stay stale after an edit.
- A `replace` import now runs in a transaction per collection: a failure while re-creating the tree rolls back and keeps the previous items.

## [2.4.1] - 2026-10-13

### Changed

- CI: GitHub Actions aligned with the org baseline (`actions/checkout` v7, `codecov/codecov-action` v7, `actions/cache` v6).
- Repository: `.twig-cs-fixer.cache` is now git-ignored.

### Dependencies

- `nowo-tech/form-kit-bundle` 2.6.0 → 2.7.1 (development lock; #51).
- `doctrine/orm` 3.7.4 → 3.7.5 (development lock; #52).
- `nowo-tech/ui-kit-bundle` 1.9.1 → 1.11.0 (development lock; #53).

## [2.4.0] - 2026-10-13

Admin chrome hooks (spec [`003-admin-chrome-hooks`](../specs/003-admin-chrome-hooks/spec.md)): hosts can theme the dashboard without copying pages. Default output is unchanged (snapshot-tested).

### Added

- `dashboard.classes`: class map (allow-listed keys: buttons, row actions, toolbar, search, list/table cells, empty state, badges, page/modal forms, modal actions…). Unset keys keep the UiKit macro / legacy classes. Twig global `nowo_breadcrumb_kit_classes`.
- `dashboard.partials`: `modals`, `modal_shell` (one shell embedded by every modal; ids and `*-body` targets preserved), `pagination` (receives `pagination`, `item_count`, `route`, `route_params`, `query`, `nav_label`, `nav_trans_domain`), `action_inner` (e.g. `@NowoUiKitBundle/partials/_action_inner.html.twig` for `row_actions_display`). Twig global `nowo_breadcrumb_kit_partials`.
- `dashboard.ui_kit_stylesheet` (default `true`), `dashboard.collections_view` (`list`|`table`), `dashboard.row_actions_position` (`start`|`end`), `dashboard.cancel_first` (modal forms).
- Twig blocks on every dashboard page and partial: slot blocks `bk_page_title`, `bk_page_intro`, `bk_page_actions`, `bk_back_link` (host layouts pull them with `block()`), page blocks (`bk_page_header`, `bk_search`, `bk_toolbar`, `bk_results`, `bk_empty_state`, `bk_collections_list`, `bk_collection_row`, `bk_collection_table_row`, `bk_collection_row_actions`, `bk_items_table`, `bk_item_row`, `bk_item_link_cell`, `bk_item_row_actions`, `bk_pagination`, `bk_breadcrumb`, `bk_page_heading`, `bk_form`, `bk_form_fields`, `bk_form_actions`…) and modal blocks (`bk_modal_*`).
- Layout contract variables: `bk_page_actions_in_layout`, `bk_page_title_in_layout`, `bk_title_suffix`.
- `@!NowoBreadcrumbKitBundle/...` Twig namespace (always the bundle copy) so an app override can extend the original page and redefine blocks only.
- New default partials `dashboard/_pagination.html.twig` and `dashboard/_modal_shell.html.twig` (markup extracted from the pages, unchanged).
- Translation key `dashboard.table_items` (all 7 locales); catalogue parity + template key tests; render tests for the default output and every hook.

### Changed

- `dashboard.js` script tag carries `nonce` from the request attribute `csp_nonce` when set.
- Full-page collection/item forms use `ui.btn()` / `ui.row_actions()` when `css_framework` is not Bootstrap (Bootstrap output unchanged).

## [2.3.2] - 2026-10-09

### Changed

- CSP: the inline `<style>` blocks in `breadcrumb.html.twig` (inline-edit toolbar) and `dashboard/layout.html.twig` (`dashboard_head`) now carry `nonce="…"` from the request attribute `csp_nonce` when it is set. Added a template scan test (inline blocks must declare the nonce; no inline event handlers).

## [2.3.1] - 2026-10-09

### Dependencies

- Composer refresh: `doctrine/orm` 3.7.4, `doctrine/dbal` 4.5.0, `nowo-tech/form-kit-bundle` 2.6.0, `nowo-tech/ui-kit-bundle` 1.9.1, Symfony 7.4.20 components (lockfile); dev tooling `phpstan/phpstan` 2.3.1, `phpstan/phpstan-phpunit` 2.1.1, `phpstan/phpstan-symfony` 2.1.0, `rector/rector` 2.7.0, `igor-php/igor-php` 0.10.1.
- Demo: Symfony 8.1.8, `twig/twig` 3.30.0; regenerated `config/reference.php`.

[2.5.0]: https://github.com/nowo-tech/BreadcrumbKitBundle/releases/tag/v2.5.0
[2.4.1]: https://github.com/nowo-tech/BreadcrumbKitBundle/releases/tag/v2.4.1
[2.4.0]: https://github.com/nowo-tech/BreadcrumbKitBundle/releases/tag/v2.4.0
[2.3.2]: https://github.com/nowo-tech/BreadcrumbKitBundle/releases/tag/v2.3.2
[2.3.1]: https://github.com/nowo-tech/BreadcrumbKitBundle/releases/tag/v2.3.1

## [2.3.0] - 2026-10-07

### Changed

- **CSP-safe config islands:** `dashboard/layout.html.twig` now emits `<script type="application/json" id="nowo-breadcrumb-kit-dashboard">` (cssFramework, importPartialUrl, dashboardBase, i18n) instead of inline `window.__breadcrumbKitDashboard` / `window.breadcrumbKitI18n` assignments. Dashboard page templates emit `<script type="application/json" id="nowo-breadcrumb-kit-dashboard-page">{"page":"…"}</script>`.
- `dashboard.js` parses the islands and merges them; falls back to `window.__breadcrumbKitDashboard` / `window.breadcrumbKitI18n` for one minor (removal planned in 2.4.0).
- Inline breadcrumb editor: the inline IIFE in `breadcrumb.html.twig` is replaced by the external `js/breadcrumb-inline.js` (delegated `data-*` hooks only). `data-breadcrumb-kit-inline-wrap` no longer carries a `="1"` value.

### Deprecated

- `window.__breadcrumbKitDashboard` global config (read-only fallback in `dashboard.js`).

### Added

- `tests/Unit/Resources/CspSafeTemplatesTest.php` guarding the no-inline-script contract.

[2.3.0]: https://github.com/nowo-tech/BreadcrumbKitBundle/releases/tag/v2.3.0

## [2.2.0] - 2026-09-28

### Security

- Empty `security.access_roles` is fail-closed (deny). `DashboardAccessSubscriber` is always registered when `allow_unauthenticated` is false.

### Changed

- **Doctrine ORM SortDirection:** replace string `'ASC'`/`'DESC'` in `#[ORM\OrderBy]` and QueryBuilder `orderBy`/`addOrderBy` with `SortDirection::Ascending`/`Descending` (doctrine/orm deprecation, https://github.com/doctrine/orm/issues/11313); require `doctrine/orm` `^3.7` where applicable.

## [2.1.9] - 2026-09-27

### Added

- **REQ-CS-008:** `igor-php/igor-php` (require-dev only), root `igor.json`, Composer/`Makefile` `igor` target, and `release-check` wiring for FrankenPHP worker-state audit.

### Changed

- **Worker safety (Igor):** justified `// @igor-ignore` annotations and/or `ResetInterface` / request-scoped fixes so `make igor` passes on package `src/`.

[2.2.0]: https://github.com/nowo-tech/BreadcrumbKitBundle/releases/tag/v2.2.0
[2.1.9]: https://github.com/nowo-tech/BreadcrumbKitBundle/releases/tag/v2.1.9

## [2.1.8] - 2026-09-24

### Fixed

- **Worker mode (FrankenPHP, no kernel reset):** a caught unique-constraint violation in the collection dashboard no longer leaves the EntityManager closed for later requests. New `BreadcrumbEntityManagerResetter` and `DashboardEntityManagerSubscriber` reset a closed manager through `ManagerRegistry::resetManager()` on **every main request** and main-request exception (so public `breadcrumb_render()` recovers too); `CollectionCrudController` resets it right after catching the violation.
- **Worker mode:** `BreadcrumbCollectionRepository::findOneByCodeAndContextKey()` and `BreadcrumbItemRepository::findAllForCollection()` use `Query::HINT_REFRESH`, so edits made by another worker or process are visible even when the identity map is not cleared between requests.
- **Worker mode:** `DashboardAccessSubscriber` and `BreadcrumbInlineEditResolver` ignore the security token when no firewall handled the main request (no `_firewall_context`), so a token left in `TokenStorage` by a previous request is not trusted.

### Documentation

- [`docs/FRANKENPHP-WORKER-AUDIT.md`](FRANKENPHP-WORKER-AUDIT.md): full audit for worker mode without kernel / `services_resetter` reset (scenario B). Spec Kit: `FR-WORKER-001`, inventory **82/82**.
- [UPGRADING.md](UPGRADING.md): 2.1.7 → 2.1.8.

[2.1.8]: https://github.com/nowo-tech/BreadcrumbKitBundle/releases/tag/v2.1.8

## [2.1.7] - 2026-08-24

### Changed

- **Demos:** MySQL env policy in FrankenPHP stack (REQ-DEMO-011).
- **QA:** add `phpstan-frankenphp` extension (REQ-CS-005).
- **Demos:** wire Hot Reload bundle in FrankenPHP demo (REQ-DEMO-001).
- **Docs:** PHP-FIG PSR evaluation (REQ-CS-007).

### Notes

- **No API or configuration changes** for integrators unless noted above.

[2.1.7]: https://github.com/nowo-tech/BreadcrumbKitBundle/releases/tag/v2.1.7

## [2.1.6] - 2026-08-20

### Security

- **Flex recipe:** ship `security_nowo_breadcrumb_kit.yaml` (`access_control` for `/breadcrumb-kit-admin`). Prefer **`^2.1.6`** so Flex installs the file (noted in 2.1.5; landed on `main` after that tag).

[2.1.6]: https://github.com/nowo-tech/BreadcrumbKitBundle/releases/tag/v2.1.6

## [2.1.5] - 2026-08-19

### Security

- **Flex recipe:** `security.access_control` for breadcrumb kit routes (REQ-SEC-004).

## [2.1.4] - 2026-08-19

### Security

- **CI:** run `composer audit --locked` after dependency install (REQ-SEC / P3).

### Fixed

- **Tests:** restore **100%** PHP line coverage (REQ-TEST-003).

## [2.1.3] - 2026-08-04

### Added

- **REQ-TWIG-004:** require `twig/extra-bundle` + `twig/string-extra`; `make check-twig-extra` in `release-check`; demos register `TwigExtraBundle`.
- **Twig-CS-Fixer:** `vincentlanglet/twig-cs-fixer`, `.twig-cs-fixer.php`, `composer twig:lint` / `twig:fix`.

### Documentation

- [INSTALLATION.md](INSTALLATION.md) / [UPGRADING.md](UPGRADING.md): host Twig Extra Bundle contract; maintainer Twig-CS-Fixer scripts.

## [2.1.2] - 2026-08-04

### Documentation

- [UPGRADING.md](UPGRADING.md) / [INSTALLATION.md](INSTALLATION.md): clarify 2.1.0 schema (`path_pattern`, `match_attributes`) — `Unknown column … path_pattern` means the host DB was not migrated; prefer `nowo_breadcrumb_kit:generate-migration --update`, or in demos/dev `doctrine:schema:update --force`.

## [2.1.1] - 2026-08-04

### Fixed

- **Dashboard item form (full page):** render all FormKit fields in type order. Explicit `form_row` lists skipped `pathPattern` / `matchAttributes`, so those fields appeared after `parent` via `form_rest`.

### Changed

- Dashboard collection/item/import Twig (partials + full-page forms) iterate unrendered children (`{% for child in form %}` / `not child.rendered`) instead of listing each field + `form_rest`.

## [2.1.0] - 2026-08-04

### Added

- **CLI:** `nowo_breadcrumb_kit:generate-migration`, `:export`, `:import`, `:preview`.
- **Events:** `BreadcrumbTrailBuiltEvent` for trail enrichers after load.
- **Matching:** item `pathPattern` (PCRE) + `matchAttributes` JSON; route name `*` when constrained by path/attributes.
- **Preview service:** `BreadcrumbTrailPreview` for synthetic requests.
- Spec Kit feature [`002-enhancements`](../specs/002-enhancements/spec.md); baseline inventory **80/80**.

### Changed

- Dashboard form partials rely on FormKit field classes (no duplicate `ui.input()` overrides).
- `DashboardGetSearchType` uses FormKit; Flex recipe registers UiKit + FormKit and ships `nowo_form_kit.yaml` stub.
- Composer requires `symfony/console`, `symfony/event-dispatcher`, and `symfony/filesystem` explicitly (CLI / events / migration writer).

### Documentation

- Spec Kit baseline (`specs/001-baseline/`): SC-001 **80/80**; FormKit/UiKit as `FR-FORM-003` / `FR-UI-001` / `FR-DEP-001`; inventory external-kit table; constitution principle VI; SPEC-DRIVEN `REQ-UI-001-kit` / `REQ-FORM-001-kit`.
- FR-DEP-002: UiKit/FormKit remain hard requires in 2.x (optional packaging deferred).
- [UPGRADING.md](UPGRADING.md): 2.0.14 → 2.1.0; USAGE / INSTALLATION cover CLI, events, and matching.

## [2.0.14] - 2026-08-04

### Added

- **FormKitBundle:** depend on [`nowo-tech/form-kit-bundle`](https://github.com/nowo-tech/FormKitBundle) ^2.0. Dashboard form types (`BreadcrumbItemType`, `BreadcrumbCollectionType`, `ImportBreadcrumbType`) use `FormOptionsTrait` + profile `breadcrumb_kit` (`#[FormKitConfig]`). Extension prepends that profile (and maps `dashboard.css_framework` → FormKit `css_framework`) without changing the host `default_profile`. Form types are registered as `form.type` services so `FormOptionsMerger` is injected.

### Fixed

- **Dashboard modals:** `base.html.twig` no longer redefines nested `nowo_ui_styles` / `nowo_ui_scripts` when calling `parent()`, which had replaced the layout Bootstrap CDN and left `data-bs-toggle="modal"` without Bootstrap JS. CSS guard `.modal.nowo-ui-modal.show { display: block; }` keeps UiKit’s `.nowo-ui-modal { display: none }` from hiding open Bootstrap modals.
- **Dashboard modals (DOM):** stop redefining nested `nowo_ui_content` inside `nowo_breadcrumb_kit_content` — Twig replaced the layout wrapper and dropped `_dashboard_modals.html.twig` from the page (Bootstrap then threw `Cannot read properties of undefined (reading 'backdrop')` for missing `#modal-bk-*` targets).
- **Dashboard forms:** apply UiKit `ui.input()` / `ui.btn()` / `ui.modal_dismiss_attrs()` on collection/item/import partials (UiKit is not a Symfony form theme — widgets need explicit classes). Modal forms force full-width inputs (override `.nowo-ui-input` max-width).

### Changed

- Symfony package constraints raised to **`^7.4 || ^8.0`** (aligned with FormKitBundle).

### Documentation

- INSTALLATION / CONFIGURATION / UPGRADING updated for FormKit composition and Symfony 7.4+.
- [UPGRADING.md](UPGRADING.md): 2.0.13 → 2.0.14.

## [2.0.13] - 2026-08-04

### Changed

- **REQ-UI-001-kit:** dashboard UI composes [UiKitBundle](https://github.com/nowo-tech/UiKitBundle) (`nowo-tech/ui-kit-bundle` ^1.4) instead of a private `_ui_macros.html.twig` / vendored `nowo-ui.css`.
  - Twig imports use `@NowoUiKitBundle/macros/ui.html.twig`.
  - Stylesheet loads via asset package `nowo_ui_kit` (`css/nowo-ui.css`); `js/dashboard.js` remains on `nowo_breadcrumb_kit`.
  - When the host has not configured `nowo_ui_kit`, the extension prepends `css_framework` / `icon_set` from `dashboard.*` (defaults `bootstrap5` / `bootstrap-icons`) so `ui.btn()` resolves without a framework argument. Explicit host `nowo_ui_kit` keys are never overridden.
  - Host apps that still reference `asset('css/nowo-ui.css', 'nowo_breadcrumb_kit')` must switch to package `nowo_ui_kit` and re-run `assets:install`.

### Fixed

- **Demo:** `GET /favicon.ico` and Chrome DevTools well-known probe return **204** (no locale prefix), avoiding noisy `NotFoundHttpException` in FrankenPHP logs.

### Documentation

- CONFIGURATION / USAGE / UPGRADING / INSTALLATION updated for UiKit composition.
- Spec Kit baseline inventory remapped to **74/74** `src/` files (UiKit owns macros/`nowo-ui.css`).
- [UPGRADING.md](UPGRADING.md): 2.0.12 → 2.0.13.

## [2.0.12] - 2026-08-01

### Added

- **`css_framework: custom` / `none` support without Bootstrap** (REQ-UI-001).
  - `dashboard.js` now reads `window.__breadcrumbKitDashboard.cssFramework` at init time. For non-bootstrap stacks it registers lightweight `[data-nowo-modal-open]` / `[data-nowo-modal-close]` handlers and dispatches a synthetic `show.bs.modal` event (with `relatedTarget`) so all existing modal listeners (form-load, confirm-delete, import) keep working without Bootstrap JS.
  - `nowo-ui.css` gains a self-contained modal overlay: `.nowo-ui-modal` (hidden by default), `.nowo-ui-modal.nowo-ui-modal-open` (visible), `body.nowo-modal-open` (scroll-lock), plus Bootstrap-shaped `.modal-dialog` / `.modal-content` / `.modal-header` / `.modal-body` / `.btn-close` styles scoped under `.nowo-ui-modal` so custom-framework hosts get correct modal chrome without any extra CSS.
  - Loading and error states inside modals use `nowo-ui-muted` / `nowo-ui-flash nowo-ui-flash--error` classes (retaining `alert alert-danger` as a dual class for bootstrap stacks).

### Documentation

- [CONFIGURATION.md](CONFIGURATION.md) — new **"Using `css_framework: custom` without Bootstrap"** section with minimal host config, theming guide, and macro attribute notes.

## [2.0.11] - 2026-07-30

### Changed

- **`nowo-ui.css`**: colours use `--nowo-ui-*` custom properties (defaults unchanged: slate/blue). Hosts remapped under `.kit-admin` without forking templates.

### Documentation

- [CONFIGURATION.md](CONFIGURATION.md) — theming via `--nowo-ui-*` tokens
- [UPGRADING.md](UPGRADING.md) — From 2.0.10 to 2.0.11

## [2.0.10] - 2026-07-30

### Changed

- Collections and items index: list filter row matches admin list UX (search input + Filter + always-visible Clear filters), separate from action toolbars.
- Added `dashboard.filter` and `dashboard.clear_filters` translation keys (kept `dashboard.search` / `dashboard.clear` for BC).
- Semantic CSS: `.nowo-ui-search` / `.nowo-ui-search__input`; Twig macros `search_form()` / `search_input()`.

## [2.0.9] - 2026-07-29

### Fixed

- **REQ-TEST-011:** `make demo-smoke` follows HTTP redirects (`curl -L`) so a `302` from `/` to `/en/` still expects a final `200`.
- Demo `config/reference.php` comments for `css_framework` / `icon_set` / pagination aligned with enums and items list.

### Changed

- **REQ-MAKE-009 / REQ-MAKE-010:** Makefiles detect Compose V2 vs `docker-compose`, and soft-include optional monorepo `update-deps` helpers so standalone CI checkouts do not fail.

## [2.0.8] - 2026-07-28

### Added

- **REQ-PHP-001:** backed enums `CssFramework`, `IconSet`, `ModalSize` for dashboard config closed sets.
- **REQ-PERF-001:** dashboard **items** list uses the same `dashboard.pagination` settings as collections.
- **REQ-ASSETS-004:** named Symfony asset package `nowo_breadcrumb_kit` (`base_path` `/bundles/nowobreadcrumbkit`).
- **REQ-TEST-011:** `make demo-smoke` + `.github/workflows/demo-smoke.yml`.

### Changed

- Twig dashboard assets load via `asset('…', 'nowo_breadcrumb_kit')` instead of hard-coded `/bundles/…` paths.
- `.github/SECURITY.md` Supported Versions updated to **2.x**.
- Spec Kit baseline inventory remapped to **76/76** `src/` files (Security, enums, CSS, UI macros).

### Documentation

- README Documentation order (REQ-DOCS-002), Symfony/stars badges (REQ-DOCS-004), TOC fixes (REQ-DOCS-005).
- `docs/SECURITY.md`: REQ-SEC-004 **Pass (conditional)** / Medium (2026-07-28).
- [UPGRADING.md](UPGRADING.md): 2.0.7 → 2.0.8 (named asset package; items pagination).

## [2.0.7] - 2026-07-27

### Added

- **REQ-UI-001:** dashboard `_ui_macros.html.twig` (bootstrap5 / bootstrap4 / tailwind / foundation / custom), semantic `nowo-ui-*` CSS (`public/css/nowo-ui.css`), demo layout CDN switching by `css_framework`, and dual-class markup on list/table/toolbar/modals.

### Documentation

- [CONFIGURATION.md](CONFIGURATION.md): CSS framework table, host `parent()` stacking, overridable Twig paths.
- [UPGRADING.md](UPGRADING.md): 2.0.6 → 2.0.7 (`assets:install` after upgrade).

## [2.0.6] - 2026-07-27

### Added

- **REQ-UI-002:** `security.access_roles` / `security.access_checker` / `security.allow_unauthenticated`, `BreadcrumbKitAccessCheckerInterface`, `ConfigurableBreadcrumbKitAccessChecker`, `DashboardAccessSubscriber`, and `DashboardSecurityPass` (compilation fails if the dashboard is enabled without SecurityBundle unless `allow_unauthenticated`).
- **REQ-UI-001 (config):** `dashboard.css_framework` and `dashboard.icon_set` with Twig globals (`nowo_breadcrumb_kit_css_framework`, `nowo_breadcrumb_kit_icon_set`).
- **REQ-MAKE-002 / REQ-REL-003:** `.scripts/check-open-prs.sh` and `make check-open-prs` wired into `release-check`.
- **REQ-CI-002:** root `.scrutinizer.yml`.
- **REQ-SF-005:** `SYMFONY_DEPRECATIONS_HELPER=max[direct]=0` in `phpunit.xml.dist` and CI.
- **REQ-DOCS-005:** table of contents on long Markdown docs; **REQ-DOCS-018:** GitHub About Description / Website / Topics.

### Changed

- **Demo:** no committed `.env.dev`; `.gitignore` adds `/.pnpm-store`; demo YAML sets `security.allow_unauthenticated: true` with empty `access_roles` (demo only — never copy to production).

### Documentation

- [CONFIGURATION.md](CONFIGURATION.md) / [SECURITY.md](SECURITY.md) / [INSTALLATION.md](INSTALLATION.md): dashboard private-access contract and host `access_control` example.
- [UPGRADING.md](UPGRADING.md): 2.0.5 → 2.0.6 (SecurityBundle required when dashboard enabled).

## [2.0.5] - 2026-07-23

### Changed

- **Demo (`demo/symfony8`):** FrankenPHP base image **PHP 8.5** (`dunglas/frankenphp:1-php8.5-alpine`); `.env.example` / `.env.test` commented per variable; demo `.gitignore` grouped by category (REQ-DEMO-003 / REQ-ENV-001 / REQ-DEMO-010).

### Added

- **REQ-DOCS-017:** `docs/images/frankenphp-friendly.png` + README FrankenPHP worker-friendly banner (after REQ-CS-005).

### Documentation

- [DEMO-FRANKENPHP.md](DEMO-FRANKENPHP.md): troubleshooting in English (REQ-DOCS-016); PHP 8.5 policy note.
- [CONTRIBUTING.md](CONTRIBUTING.md): note that PHPStan includes `nowo-tech/phpstan-frankenphp` (require-dev).
- [UPGRADING.md](UPGRADING.md): 2.0.4 → 2.0.5 (no API or schema changes).

## [2.0.4] - 2026-07-23

### Changed

- **Static analysis:** clear PHPStan level 8 findings (typing, form `@extends`, DataTransformer generics, redundant guards). Empty `phpstan-baseline.neon` kept in the tree for future suppressions.
- **Dev tooling:** require-dev [`nowo-tech/phpstan-frankenphp`](https://github.com/nowo-tech/PhpStanFrankenPhp) (`^1.0`); `phpstan.neon.dist` includes classic + worker rulesets. PHP CS Fixer enables `fully_qualified_strict_types.import_symbols`.
- **`composer.lock` / demo lock:** dependency sync (incl. `nowo-tech/phpstan-frankenphp` v1.0.1). No runtime `require` changes.

### Documentation

- [UPGRADING.md](UPGRADING.md): 2.0.3 → 2.0.4 (no API or schema changes).

## [2.0.3] - 2026-07-22

### Changed

- **Demo (`demo/symfony8`):** FrankenPHP classic vs worker is selected with **`FRANKENPHP_MODE`** (`.env` / Compose; default `worker`), independent of `APP_ENV`. Entrypoint extracted to `docker/entrypoint.sh`.

### Documentation

- [DEMO-FRANKENPHP.md](DEMO-FRANKENPHP.md): document `FRANKENPHP_MODE` and align overview / dev-vs-prod with the entrypoint.
- [UPGRADING.md](UPGRADING.md): 2.0.2 → 2.0.3 (no API or schema changes).

## [2.0.2] - 2026-07-16

### Changed

- **Demo:** removed `demo/symfony7/` (port 8020). The maintained FrankenPHP demo is **`demo/symfony8/`** only (Symfony 8.1 / PHP 8.4, port **8021**). README, INSTALLATION, DEMO-FRANKENPHP, and related docs updated accordingly.
- **Git hygiene (REQ-GIT-001):** CI job + `make check-no-cursor-coauthor` / `make setup-hooks` reject Cursor `Co-authored-by` trailers; `release-check` runs the check first.

### Added

- [CODE_OF_CONDUCT.md](../CODE_OF_CONDUCT.md) (Contributor Covenant 2.1).
- Spec Kit baseline: [`.specify/`](../.specify/), Cursor skills (`.cursor/skills/speckit-*`), [`docs/SPEC-KIT.md`](SPEC-KIT.md), [`specs/001-baseline/`](../specs/001-baseline/).
- [`docs/GITHUB_CI.md`](GITHUB_CI.md) — CI matrix and git-history checks.

### Documentation

- [UPGRADING.md](UPGRADING.md): 2.0.1 → 2.0.2 (no API or schema changes).
- [CONTRIBUTING.md](CONTRIBUTING.md), [RELEASE.md](RELEASE.md), [SPEC-DRIVEN-DEVELOPMENT.md](SPEC-DRIVEN-DEVELOPMENT.md) aligned with Spec Kit and REQ-GIT-001.

## [2.0.1] - 2026-07-05

### Changed

- **`composer.lock`:** bumped dev/tooling dependencies (PHPStan 2.2.5, Rector 2.5.3, PHPUnit-related `nikic/php-parser` 5.8.0, `phpstan/phpstan-phpunit` 2.0.18, transitive `twig/twig` 3.28.0). No runtime `require` changes.

## [2.0.0] - 2026-07-05

### Changed

- **Breaking:** Doctrine table names now use the `dashboard_breadcrumb_*` prefix (`dashboard_breadcrumb_collection`, `dashboard_breadcrumb_item`), aligned with [DashboardMenuBundle](https://github.com/nowo-tech/DashboardMenuBundle).
- **`doctrine.table_prefix`** is applied at runtime via `TablePrefixSubscriber` (same pattern as dashboard menu).

### Added

- Dashboard/form translations: **de**, **fr**, **it**, **nl**, **pt** (`NowoBreadcrumbKitBundle.{locale}.yaml`).
- Unit tests for `TablePrefixSubscriber`; DI integration test asserts subscriber registration.

### Migration

Rename existing tables before deploying (or drop/recreate in dev):

| Old | New |
|-----|-----|
| `nowo_breadcrumb_collection` | `dashboard_breadcrumb_collection` |
| `nowo_breadcrumb_item` | `dashboard_breadcrumb_item` |

With `doctrine.table_prefix: app_`, physical names become `app_dashboard_breadcrumb_*`.

## [1.2.1] - 2026-07-03

### Fixed

- **CI:** Symfony **8.0** / **8.1** matrix cells now override `composer.json` `platform.php` (8.2.0) with the matrix PHP version before install, and require **`doctrine/doctrine-bundle` ^3.0** (2.x does not support Symfony 8; 3.x requires PHP ^8.4).
- Demo `composer.lock` files refreshed for Symfony 8 / Doctrine 3 compatibility.

### Documentation

- [INSTALLATION.md](INSTALLATION.md): Symfony 8 + `doctrine/doctrine-bundle` ^3 note.
- [UPGRADING.md](UPGRADING.md): 1.2.0 → 1.2.1 (no API changes).

## [1.2.0] - 2026-07-03

### Added

- **`presentation` configuration** (YAML under `nowo_breadcrumb_kit.presentation`):
  - `home_icon` — global fallback when a collection has no `homeIcon`.
  - `home_icon_replaces_label` — when `true` (default), the first crumb can show only the home icon; the text label remains in `aria-label`.
  - `hide_when_single_root` — when `true`, hides the trail on pages where the only crumb is the root item and it is the current page (typical home). Per-collection override via `responsiveConfig.hide_when_single_root` in the dashboard.
- Twig partial **`_breadcrumb_crumb.html.twig`** for a single crumb (link, current, or plain text + optional icon).
- Unit tests for single-root hiding and home-icon presentation on `BreadcrumbLoader`.

### Changed

- **`BreadcrumbTrailView`:** new property `homeIconReplacesLabel` (passed from config).
- **`breadcrumb.html.twig`:** includes `_breadcrumb_crumb.html.twig`; wrapper renders only when the trail has nodes or inline-edit toolbar is shown.
- Dashboard collection form: help text for `homeIcon` field (EN/ES).

### Documentation

- [CONFIGURATION.md](CONFIGURATION.md): `presentation.*` reference and example YAML.
- [USAGE.md](USAGE.md): presentation options and `_breadcrumb_crumb.html.twig` override.

## [1.1.0] - 2026-07-03

### Changed

- **Minimum Symfony version is 7.0** (`^7.0 || ^8.0` for Symfony components). Symfony **6.4 is no longer supported**. Minimum PHP remains **8.2** (`>=8.2 <8.6`).
- CI matrix: Symfony **6.4** removed; tests cover Symfony **7.0**, **7.4**, **8.0**, and **8.1**.

### Fixed

- CI: Symfony **8.1** job sets Composer `platform.php` to **8.4.1** (Symfony 8.1 requires PHP >= 8.4.1; the previous `8.4` override resolved as 8.4.0 and broke dependency resolution).

### Documentation

- Requirements updated in README, INSTALLATION, and UPGRADING (Symfony 7+, Symfony 8.1 / PHP 8.4.1 note).

## [1.0.0] - 2026-07-03

First public release.

### Added

- **Core:** Doctrine entities (`BreadcrumbCollection`, `BreadcrumbItem`), `BreadcrumbLoader`, `BreadcrumbUrlResolver`, PSR-6 item-list cache, Twig helpers (`breadcrumb_trail`, `breadcrumb_render`, `breadcrumb_kit_dashboard_collections_url`).
- **Dashboard CRUD** (opt-in): `dashboard.enabled` + `dashboard.path_prefix`; collections/items management, JSON export/import, inline-edit iframe support, pagination (`dashboard.pagination`), modal sizes (`dashboard.modals`), UI aligned with [DashboardMenuBundle](https://github.com/nowo-tech/DashboardMenuBundle).
- **Symfony Flex recipe** (`.symfony/recipe/nowo-tech/breadcrumb-kit-bundle/1.0/`): bundle registration, default config, optional dashboard routes stub.
- **Demos:** FrankenPHP + MySQL — Symfony 7 (`demo/symfony7/`, port **8020**) and Symfony 8.1 / PHP 8.4 (`demo/symfony8/`, port **8021**).
- **Dev tooling:** Docker (`Dockerfile`, `docker-compose.yml`), root `Makefile`, Web Profiler data collector, PHPUnit (~99.5% line coverage on included `src/`), PHPStan, Rector, CI/release workflows.
- Explicit `symfony/yaml` dependency for the DI extension.

### Fixed

- **Twig (REQ-TWIG-001):** `TwigPathsPass` **`prependPath()`** for app overrides under `templates/bundles/NowoBreadcrumbKitBundle/`, then **`addPath()`** for bundle views; resolves **`twig.loader.native`** through chained aliases.
- DI extension registers `%nowo_breadcrumb_kit.*%` parameters before loading `services.yaml`.
- `BreadcrumbKitExtension::getAlias()` returns `nowo_breadcrumb_kit` (documented YAML root key).

### Documentation

- Full `docs/` set (installation, configuration, usage, security, upgrading, spec-driven development, FrankenPHP demos).
- Translation override procedure (REQ-I18N-001) and dashboard security surface documented.
