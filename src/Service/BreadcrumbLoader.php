<?php

declare(strict_types=1);

namespace Nowo\BreadcrumbKitBundle\Service;

use Nowo\BreadcrumbKitBundle\Contract\BreadcrumbLinkAccessCheckerInterface;
use Nowo\BreadcrumbKitBundle\Dto\BreadcrumbCollapse;
use Nowo\BreadcrumbKitBundle\Dto\BreadcrumbNode;
use Nowo\BreadcrumbKitBundle\Dto\BreadcrumbTrailView;
use Nowo\BreadcrumbKitBundle\Entity\BreadcrumbCollection;
use Nowo\BreadcrumbKitBundle\Entity\BreadcrumbItem;
use Nowo\BreadcrumbKitBundle\Event\BreadcrumbTrailBuiltEvent;
use Nowo\BreadcrumbKitBundle\Profiler\BreadcrumbProfilerRecorder;
use Nowo\BreadcrumbKitBundle\Repository\BreadcrumbCollectionRepository;
use Nowo\BreadcrumbKitBundle\Repository\BreadcrumbItemRepository;
use Nowo\BreadcrumbKitBundle\Security\BreadcrumbIconSanitizer;
use Nowo\BreadcrumbKitBundle\Settings\BreadcrumbKitConfigProviderInterface;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;
use Throwable;

/**
 * Loads item definitions (optional cache), picks the best route match, walks parents, resolves labels/URLs.
 */
final readonly class BreadcrumbLoader implements BreadcrumbLoaderInterface
{
    // v2 (2.11): cached rows carry sanitized icons; entries written by older versions are not read.
    private const CACHE_PREFIX = 'nowo_breadcrumb_kit.items.v2.';

    /**
     * @param list<string> $paramMapAttributes request attributes a mapped parameter may read (param_map.attributes)
     */
    public function __construct(
        private BreadcrumbCollectionRepository $collectionRepository,
        private BreadcrumbItemRepository $itemRepository,
        private BreadcrumbUrlResolverInterface $urlResolver,
        private RequestStack $requestStack,
        private ?string $defaultLocale,
        private ?CacheItemPoolInterface $cachePool = null,
        private int $cacheTtl = 60,
        private ?BreadcrumbProfilerRecorder $profilerRecorder = null,
        private bool $hideWhenSingleRoot = false,
        private bool $homeIconReplacesLabel = true,
        private ?string $defaultHomeIcon = null,
        private ?EventDispatcherInterface $eventDispatcher = null,
        private BreadcrumbCollapse $defaultCollapse = new BreadcrumbCollapse(),
        private ?BreadcrumbLinkAccessCheckerInterface $linkAccessChecker = null,
        private array $paramMapAttributes = [],
        private LoggerInterface $logger = new NullLogger(),
        private ?BreadcrumbCurrentLabelProviderInterface $currentLabel = null,
        private ?BreadcrumbKitConfigProviderInterface $settings = null,
    ) {
    }

    /**
     * PSR-6 key of the cached item list for a collection (shared with {@see BreadcrumbCacheInvalidator}).
     */
    public static function cacheKey(int $collectionId): string
    {
        return md5(self::CACHE_PREFIX.$collectionId);
    }

    public function loadTrailView(string $collectionCode, string $contextKey = ''): BreadcrumbTrailView
    {
        $request = $this->requestStack->getCurrentRequest();

        $collection = $this->collectionRepository->findOneByCodeAndContextKey($collectionCode, $contextKey);
        if (!$collection instanceof BreadcrumbCollection) {
            return $this->finishTrail(
                new BreadcrumbTrailView([]),
                $collectionCode,
                $contextKey,
                'collection_not_found',
                $request,
                null,
            );
        }

        if (!$request instanceof Request) {
            return $this->finishTrail(
                $this->emptyView($collection),
                $collectionCode,
                $contextKey,
                'no_http_request',
                null,
                null,
            );
        }

        $locale = $request->getLocale();
        $rows = $this->loadItemRows($collection);

        $currentRoute = $request->attributes->get('_route');
        $routeName = \is_scalar($currentRoute) && '' !== (string) $currentRoute ? (string) $currentRoute : '';
        /** @var array<string, scalar|null> $routeParams */
        $routeParams = (array) $request->attributes->get('_route_params', []);

        $best = $this->pickBestMatch($rows, $routeName, $routeParams, $request);
        if (null === $best) {
            return $this->finishTrail(
                $this->emptyView($collection),
                $collectionCode,
                $contextKey,
                '' === $routeName ? 'no_route' : 'no_item_match',
                $request,
                null,
            );
        }

        $chain = $this->walkParentChain($rows, $best);
        $nodes = [];
        $n = \count($chain);
        foreach ($chain as $i => $row) {
            $label = $this->resolveLabelFromRow($row, $locale);
            $isLast = $i === $n - 1;
            $merged = [];
            $url = null;
            $linkEnabled = (bool) $row['link_enabled'];
            if ($linkEnabled) {
                $rowRoute = (string) ($row['route_name'] ?? '');
                if ('*' !== $rowRoute && '' !== $rowRoute) {
                    [$dynamicKeys, $paramMap] = BreadcrumbParamMap::split($this->castDynamicKeys($row['dynamic_keys'] ?? null));
                    [$url, $merged] = $this->urlResolver->resolve(
                        $rowRoute,
                        // Static values win over mapped ones; the resolver only copies what is still missing.
                        (\is_array($row['static_params']) ? $row['static_params'] : []) + BreadcrumbParamMap::resolve($paramMap, $request, $this->paramMapAttributes),
                        $dynamicKeys,
                    );
                    if (null !== $url && !$isLast && !$this->canLink($rowRoute, $merged)) {
                        $url = null;
                        $merged = [];
                        $linkEnabled = false;
                    }
                }
                if ($isLast) {
                    $url = null;
                }
            }

            $nodes[] = new BreadcrumbNode(
                label: $label,
                url: $url,
                linkEnabled: $linkEnabled,
                current: $isLast,
                icon: isset($row['icon']) ? (string) $row['icon'] : null,
                routeParams: $merged,
            );
        }

        $nodes = $this->withCurrentLabel($nodes, $routeName, $routeParams, $collectionCode, $contextKey, $locale, $routeName === ($best['route_name'] ?? null));
        $nodes = $this->finalizeNodes($nodes, $collection);

        $responsive = $collection->getResponsiveConfig();

        $view = new BreadcrumbTrailView(
            nodes: $nodes,
            homeIcon: $this->homeIcon($collection),
            separatorIcon: $collection->getSeparatorIcon(),
            classList: $collection->getClassList(),
            classItem: $collection->getClassItem(),
            classSeparator: $collection->getClassSeparator(),
            classCurrent: $collection->getClassCurrent(),
            responsiveConfig: \is_array($responsive) ? $responsive : [],
            homeIconReplacesLabel: $this->homeIconReplacesLabel,
            collapse: $this->resolveCollapse($responsive),
        );

        return $this->finishTrail(
            $view,
            $collectionCode,
            $contextKey,
            'ok',
            $request,
            isset($best['route_name']) ? (string) $best['route_name'] : null,
        );
    }

    /**
     * 2.17: the label the page set for this request ({@see BreadcrumbCurrentLabelInterface}) replaces the label of the
     * current (last) crumb; without one the trail is unchanged. Only when the matched item names the request route
     * itself: a generic (`*` + path / attributes) item is a section, not the page (audit MF-M1).
     *
     * @param list<BreadcrumbNode>       $nodes
     * @param array<string, scalar|null> $routeParams
     *
     * @return list<BreadcrumbNode>
     */
    private function withCurrentLabel(array $nodes, string $routeName, array $routeParams, string $collectionCode, string $contextKey, string $locale, bool $matchedByRoute): array
    {
        if (!$matchedByRoute) {
            return $nodes;
        }

        $label = $this->currentLabel?->currentLabelFor($routeName, $routeParams, $collectionCode, $contextKey, $locale);
        $last = array_key_last($nodes);
        // The walked chain always ends with the matched (current) item.
        if (null === $label || null === $last) {
            return $nodes;
        }

        $node = $nodes[$last];
        $nodes[$last] = new BreadcrumbNode($label, $node->url, $node->linkEnabled, $node->current, $node->icon, $node->routeParams);

        return $nodes;
    }

    /**
     * A checker that fails drops the link and keeps the page: the trail is decoration, a permission backend outage must
     * not turn every page into a 500.
     *
     * @param array<string, scalar|null> $params
     */
    private function canLink(string $route, array $params): bool
    {
        if (null === $this->linkAccessChecker) {
            return true;
        }

        try {
            return $this->linkAccessChecker->canLink($route, $params);
        } catch (Throwable $e) {
            $this->logger->error('Breadcrumb link access checker failed, link dropped.', [
                'bundle' => 'NowoBreadcrumbKitBundle',
                'action' => 'link_access_checker',
                'route' => $route,
                'exception' => $e::class,
            ]);

            return false;
        }
    }

    /**
     * Returns the breadcrumb item entity that matches the current request for the given collection, if any.
     * Standard-host helper (entity); not part of {@see BreadcrumbLoaderInterface}.
     */
    public function findMatchingItemForCurrentRequest(string $collectionCode, string $contextKey = ''): ?BreadcrumbItem
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request instanceof Request) {
            return null;
        }

        $collection = $this->collectionRepository->findOneByCodeAndContextKey($collectionCode, $contextKey);
        if (!$collection instanceof BreadcrumbCollection) {
            return null;
        }

        $cid = $collection->getId();
        if (null === $cid) {
            return null;
        }

        $rows = $this->loadItemRows($collection);
        $currentRoute = $request->attributes->get('_route');
        $routeName = \is_scalar($currentRoute) && '' !== (string) $currentRoute ? (string) $currentRoute : '';
        /** @var array<string, scalar|null> $routeParams */
        $routeParams = (array) $request->attributes->get('_route_params', []);

        $best = $this->pickBestMatch($rows, $routeName, $routeParams, $request);
        if (null === $best || !isset($best['id'])) {
            return null;
        }

        $id = $best['id'];
        if (!\is_int($id) && !\is_string($id)) {
            return null;
        }

        $intId = (int) $id;
        if ($intId <= 0) {
            return null;
        }

        return $this->itemRepository->find($intId);
    }

    /**
     * Collection home icon (editor-supplied, sanitized) or the configured presentation.home_icon (trusted config).
     */
    private function homeIcon(BreadcrumbCollection $collection): ?string
    {
        return BreadcrumbIconSanitizer::sanitizeOrNull($collection->getHomeIcon()) ?? $this->defaultHomeIcon;
    }

    private function emptyView(BreadcrumbCollection $collection): BreadcrumbTrailView
    {
        $responsive = $collection->getResponsiveConfig();

        return new BreadcrumbTrailView(
            [],
            $this->homeIcon($collection),
            $collection->getSeparatorIcon(),
            $collection->getClassList(),
            $collection->getClassItem(),
            $collection->getClassSeparator(),
            $collection->getClassCurrent(),
            \is_array($responsive) ? $responsive : [],
            $this->homeIconReplacesLabel,
            $this->resolveCollapse($responsive),
        );
    }

    /**
     * Global `presentation.collapse` merged with the collection `responsiveConfig.collapse` override.
     *
     * @param array<string, mixed>|null $responsive
     */
    private function resolveCollapse(?array $responsive): BreadcrumbCollapse
    {
        if (null === $responsive || !\array_key_exists('collapse', $responsive)) {
            return $this->defaultCollapse;
        }

        return $this->defaultCollapse->withOverride($responsive['collapse']);
    }

    /**
     * @param list<BreadcrumbNode> $nodes
     *
     * @return list<BreadcrumbNode>
     */
    private function finalizeNodes(array $nodes, BreadcrumbCollection $collection): array
    {
        if (!$this->shouldHideSingleRoot($nodes, $collection)) {
            return $nodes;
        }

        return [];
    }

    /**
     * @param list<BreadcrumbNode> $nodes
     */
    private function shouldHideSingleRoot(array $nodes, BreadcrumbCollection $collection): bool
    {
        if (1 !== \count($nodes)) {
            return false;
        }

        if (!$nodes[0]->current) {
            return false;
        }

        $responsive = $collection->getResponsiveConfig();
        if (\is_array($responsive) && \array_key_exists('hide_when_single_root', $responsive)) {
            return (bool) $responsive['hide_when_single_root'];
        }

        return $this->hideWhenSingleRoot;
    }

    /**
     * @param 'collection_not_found'|'no_http_request'|'no_route'|'no_item_match'|'ok' $status
     */
    private function finishTrail(
        BreadcrumbTrailView $view,
        string $collectionCode,
        string $contextKey,
        string $status,
        ?Request $request,
        ?string $matchedItemRoute,
    ): BreadcrumbTrailView {
        $this->profile($collectionCode, $contextKey, $view, $status, $request, $matchedItemRoute);

        if (null === $this->eventDispatcher) {
            return $view;
        }

        $event = new BreadcrumbTrailBuiltEvent($view, $collectionCode, $contextKey, $status, $request, $matchedItemRoute);
        $this->eventDispatcher->dispatch($event);

        return $event->getView();
    }

    /**
     * @param 'collection_not_found'|'no_http_request'|'no_route'|'no_item_match'|'ok' $status
     */
    private function profile(
        string $collectionCode,
        string $contextKey,
        BreadcrumbTrailView $view,
        string $status,
        ?Request $request,
        ?string $matchedItemRoute,
    ): void {
        if (null === $this->profilerRecorder) {
            return;
        }

        $route = null;
        if ($request instanceof Request) {
            $r = $request->attributes->get('_route');
            $route = \is_scalar($r) ? (string) $r : null;
        }

        $this->profilerRecorder->record($collectionCode, $contextKey, $view, $status, $route, $matchedItemRoute);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function loadItemRows(BreadcrumbCollection $collection): array
    {
        $cid = $collection->getId();
        if (null === $cid) {
            return [];
        }

        $cacheKey = self::cacheKey($cid);
        if ($this->cachePool instanceof CacheItemPoolInterface) {
            $item = $this->cachePool->getItem($cacheKey);
            if ($item->isHit()) {
                $raw = $item->get();
                if ($this->isItemRowList($raw)) {
                    /* @var list<array<string, mixed>> $raw */

                    return $raw;
                }
            }
        }

        $entities = $this->itemRepository->findAllForCollection($collection);
        $rows = [];
        foreach ($entities as $entity) {
            $rows[] = $this->entityToRow($entity);
        }

        if ($this->cachePool instanceof CacheItemPoolInterface) {
            $cacheItem = $this->cachePool->getItem($cacheKey);
            $cacheItem->set($rows);
            // REQ-RUNTIME-004: the lifetime is asked from the settings port on every write (never fixed at container build).
            $cacheItem->expiresAfter($this->settings?->current()->cacheTtl ?? $this->cacheTtl);
            $this->cachePool->save($cacheItem);
        }

        /* @var list<array<string, mixed>> $rows */

        return $rows;
    }

    /**
     * @return array<string, mixed>
     */
    private function entityToRow(BreadcrumbItem $item): array
    {
        return [
            'id' => $item->getId(),
            'parent_id' => $item->getParent()?->getId(),
            'route_name' => $item->getRouteName(),
            'path_pattern' => $item->getPathPattern(),
            'match_attributes' => $item->getMatchAttributes() ?? [],
            'static_params' => $item->getStaticRouteParams() ?? [],
            'dynamic_keys' => $item->getDynamicParamKeys(),
            'link_enabled' => $item->isLinkEnabled(),
            'label' => $item->getLabel(),
            'translations' => $item->getTranslations() ?? [],
            // Printed |raw by the themes: values stored before 2.11 (or written around the form/import) are
            // re-sanitized here; invalid markup renders no icon.
            'icon' => BreadcrumbIconSanitizer::sanitizeOrNull($item->getIcon()),
        ];
    }

    /**
     * @param list<array<string, mixed>> $rows
     * @param array<string, scalar|null> $routeParams
     *
     * @return array<string, mixed>|null
     */
    private function pickBestMatch(array $rows, string $routeName, array $routeParams, Request $request): ?array
    {
        $candidates = [];
        foreach ($rows as $row) {
            if (!$this->rowMatchesRequest($row, $routeName, $routeParams, $request)) {
                continue;
            }
            $static = \is_array($row['static_params'] ?? null) ? $row['static_params'] : [];
            $matchAttrs = \is_array($row['match_attributes'] ?? null) ? $row['match_attributes'] : [];
            $pathPattern = isset($row['path_pattern']) && \is_string($row['path_pattern']) ? $row['path_pattern'] : '';
            $score = \count($static) + \count($matchAttrs) + ('' !== $pathPattern ? 10 : 0);
            $candidates[] = ['row' => $row, 'score' => $score];
        }

        if ([] === $candidates) {
            return null;
        }

        usort($candidates, static fn (array $a, array $b): int => $b['score'] <=> $a['score']);

        return $candidates[0]['row'];
    }

    /**
     * @param array<string, mixed>       $row
     * @param array<string, scalar|null> $routeParams
     */
    private function rowMatchesRequest(array $row, string $routeName, array $routeParams, Request $request): bool
    {
        $rowRoute = (string) ($row['route_name'] ?? '');
        $pathPatternRaw = $row['path_pattern'] ?? null;
        $pathPattern = \is_string($pathPatternRaw) ? trim($pathPatternRaw) : '';
        $matchAttrs = \is_array($row['match_attributes'] ?? null) ? $row['match_attributes'] : [];

        $wildcard = '*' === $rowRoute;
        if ($wildcard && '' === $pathPattern && [] === $matchAttrs) {
            return false;
        }

        if (!$wildcard) {
            if ('' === $rowRoute || $rowRoute !== $routeName) {
                return false;
            }
        }

        if ('' !== $pathPattern && !$this->pathPatternMatches($pathPattern, $request->getPathInfo())) {
            return false;
        }

        if (!$this->staticParamsMatch(\is_array($row['static_params'] ?? null) ? $row['static_params'] : [], $routeParams)) {
            return false;
        }

        return $this->requestAttributesMatch($matchAttrs, $request);
    }

    private function pathPatternMatches(string $pattern, string $pathInfo): bool
    {
        $delimited = '#'.$pattern.'#u';
        $result = @preg_match($delimited, $pathInfo);
        if (false === $result) {
            return false;
        }

        return 1 === $result;
    }

    /**
     * @param array<string, scalar|null> $expected
     */
    private function requestAttributesMatch(array $expected, Request $request): bool
    {
        foreach ($expected as $key => $value) {
            if ('' === $key) {
                return false;
            }
            if (!$request->attributes->has($key)) {
                return false;
            }
            $actual = $request->attributes->get($key);
            if (!\is_scalar($actual) && null !== $actual) {
                return false;
            }
            if ((string) $actual !== (string) $value) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param array<string, scalar|null> $static
     * @param array<string, scalar|null> $routeParams
     */
    private function staticParamsMatch(array $static, array $routeParams): bool
    {
        foreach ($static as $key => $value) {
            if (!\array_key_exists($key, $routeParams)) {
                return false;
            }
            if ((string) $routeParams[$key] !== (string) $value) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param list<array<string, mixed>> $rows
     * @param array<string, mixed>       $leaf
     *
     * @return list<array<string, mixed>> Root → current
     */
    private function walkParentChain(array $rows, array $leaf): array
    {
        $byId = [];
        foreach ($rows as $r) {
            if (isset($r['id'])) {
                $byId[(int) $r['id']] = $r;
            }
        }

        $chain = [];
        $cur = $leaf;
        $guard = 0;
        while (null !== $cur && $guard++ < 256) {
            $chain[] = $cur;
            $pid = $cur['parent_id'] ?? null;
            if (null === $pid) {
                break;
            }
            $cur = $byId[(int) $pid] ?? null;
        }

        return array_reverse($chain);
    }

    /**
     * @param array<string, mixed> $row
     */
    private function resolveLabelFromRow(array $row, string $locale): string
    {
        $translations = \is_array($row['translations'] ?? null) ? $row['translations'] : [];
        if (isset($translations[$locale]) && \is_scalar($translations[$locale]) && '' !== (string) $translations[$locale]) {
            return (string) $translations[$locale];
        }
        $def = $this->defaultLocale;
        if (null !== $def && isset($translations[$def]) && \is_scalar($translations[$def]) && '' !== (string) $translations[$def]) {
            return (string) $translations[$def];
        }
        $label = $row['label'] ?? null;

        return \is_scalar($label) ? (string) $label : '';
    }

    /**
     * @return list<string>|null
     */
    private function castDynamicKeys(mixed $value): ?array
    {
        if (!\is_array($value)) {
            return null;
        }
        $out = [];
        foreach ($value as $item) {
            if (\is_string($item)) {
                $out[] = $item;
            }
        }

        return $out;
    }

    private function isItemRowList(mixed $raw): bool
    {
        if (!\is_array($raw)) {
            return false;
        }
        $i = 0;
        foreach ($raw as $k => $row) {
            if ($k !== $i || !\is_array($row)) {
                return false;
            }
            ++$i;
        }

        return true;
    }
}
