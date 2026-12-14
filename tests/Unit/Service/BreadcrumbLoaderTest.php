<?php

declare(strict_types=1);

namespace Nowo\BreadcrumbKitBundle\Tests\Unit\Service;

use Nowo\BreadcrumbKitBundle\Dto\BreadcrumbCollapse;
use Nowo\BreadcrumbKitBundle\Dto\BreadcrumbNode;
use Nowo\BreadcrumbKitBundle\Dto\BreadcrumbTrailView;
use Nowo\BreadcrumbKitBundle\Entity\BreadcrumbCollection;
use Nowo\BreadcrumbKitBundle\Entity\BreadcrumbItem;
use Nowo\BreadcrumbKitBundle\Event\BreadcrumbTrailBuiltEvent;
use Nowo\BreadcrumbKitBundle\Profiler\BreadcrumbProfilerRecorder;
use Nowo\BreadcrumbKitBundle\Repository\BreadcrumbCollectionRepository;
use Nowo\BreadcrumbKitBundle\Repository\BreadcrumbItemRepository;
use Nowo\BreadcrumbKitBundle\Service\BreadcrumbLoader;
use Nowo\BreadcrumbKitBundle\Service\BreadcrumbUrlResolverInterface;
use Nowo\BreadcrumbKitBundle\Settings\BreadcrumbKitConfig;
use Nowo\BreadcrumbKitBundle\Tests\Support\MutableConfigProvider;
use PHPUnit\Framework\TestCase;
use Psr\Cache\CacheItemInterface;
use Psr\Cache\CacheItemPoolInterface;
use ReflectionProperty;
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

final class BreadcrumbLoaderTest extends TestCase
{
    public function testLoadTrailViewBuildsChainFromBestRouteMatch(): void
    {
        $collection = new BreadcrumbCollection();
        $collection->setCode('default');
        $collection->setContextKey('');
        $collection->setName('Main');

        $root = new BreadcrumbItem();
        $root->setCollection($collection);
        $root->setRouteName('app_home');
        $root->setStaticRouteParams([]);
        $root->setLabel('Home');
        $root->setLinkEnabled(true);

        $leaf = new BreadcrumbItem();
        $leaf->setCollection($collection);
        $leaf->setParent($root);
        $leaf->setRouteName('product_show');
        $leaf->setStaticRouteParams(['id' => '5']);
        $leaf->setLabel('Product');
        $leaf->setLinkEnabled(true);

        $ref = new ReflectionProperty(BreadcrumbItem::class, 'id');
        $ref->setValue($root, 1);
        $ref->setValue($leaf, 2);

        $refC = new ReflectionProperty(BreadcrumbCollection::class, 'id');
        $refC->setValue($collection, 10);

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->with('default', '')->willReturn($collection);

        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->with($collection)->willReturn([$root, $leaf]);

        $urlResolver = $this->createMock(BreadcrumbUrlResolverInterface::class);
        $urlResolver->expects(self::exactly(2))
            ->method('resolve')
            ->willReturnCallback(static fn (string $routeName): array => 'app_home' === $routeName ? ['/', []] : ['/p', []]);

        $request = Request::create('/product/5');
        $request->attributes->set('_route', 'product_show');
        $request->attributes->set('_route_params', ['id' => 5]);

        $stack = new RequestStack();
        $stack->push($request);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $itemRepo,
            $urlResolver,
            $stack,
            'en',
            null,
            60,
        );

        $view = $loader->loadTrailView('default', '');
        self::assertCount(2, $view->nodes);
        self::assertSame('Home', $view->nodes[0]->label);
        self::assertSame('/', $view->nodes[0]->url);
        self::assertFalse($view->nodes[0]->current);
        self::assertSame('Product', $view->nodes[1]->label);
        self::assertNull($view->nodes[1]->url);
        self::assertTrue($view->nodes[1]->current);
    }

    public function testLoadTrailViewSanitizesStoredIcons(): void
    {
        $collection = new BreadcrumbCollection();
        $collection->setCode('default');
        $collection->setContextKey('');
        // Stored before 2.11 (no form/import validation): never rendered.
        $collection->setHomeIcon('<img src=x onerror=alert(1)>');

        $root = new BreadcrumbItem();
        $root->setCollection($collection);
        $root->setRouteName('app_home');
        $root->setLabel('Home');
        $root->setIcon('<i class="bi bi-house" onmouseover="alert(1)"></i>');

        $leaf = new BreadcrumbItem();
        $leaf->setCollection($collection);
        $leaf->setParent($root);
        $leaf->setRouteName('product_show');
        $leaf->setLabel('Product');
        $leaf->setIcon('<span aria-hidden="true" data-x="1">📦</span>');

        $ref = new ReflectionProperty(BreadcrumbItem::class, 'id');
        $ref->setValue($root, 1);
        $ref->setValue($leaf, 2);
        (new ReflectionProperty(BreadcrumbCollection::class, 'id'))->setValue($collection, 10);

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$root, $leaf]);
        $urlResolver = $this->createMock(BreadcrumbUrlResolverInterface::class);
        $urlResolver->method('resolve')->willReturn(['/', []]);

        $request = Request::create('/product');
        $request->attributes->set('_route', 'product_show');
        $stack = new RequestStack();
        $stack->push($request);

        $loader = new BreadcrumbLoader($colRepo, $itemRepo, $urlResolver, $stack, 'en', null, 60, defaultHomeIcon: '<b>⌂</b>');

        $view = $loader->loadTrailView('default', '');

        self::assertCount(2, $view->nodes);
        self::assertNull($view->nodes[0]->icon);
        self::assertSame('<span aria-hidden="true">📦</span>', $view->nodes[1]->icon);
        // Unsafe collection value falls back to the configured (trusted) presentation.home_icon.
        self::assertSame('<b>⌂</b>', $view->homeIcon);
    }

    public function testLoadTrailViewReturnsEmptyWhenNoCollection(): void
    {
        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn(null);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $urlResolver = $this->createMock(BreadcrumbUrlResolverInterface::class);

        $request = Request::create('/');
        $request->attributes->set('_route', 'x');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $loader = new BreadcrumbLoader($colRepo, $itemRepo, $urlResolver, $stack, 'en', null, 60);
        $view = $loader->loadTrailView('missing', '');

        self::assertSame([], $view->nodes);
    }

    public function testPicksMoreSpecificStaticParams(): void
    {
        $collection = new BreadcrumbCollection();
        $collection->setCode('default');
        $collection->setContextKey('');

        $generic = new BreadcrumbItem();
        $generic->setCollection($collection);
        $generic->setRouteName('catalog');
        $generic->setStaticRouteParams([]);
        $generic->setLabel('Catalog');
        $generic->setLinkEnabled(true);

        $specific = new BreadcrumbItem();
        $specific->setCollection($collection);
        $specific->setRouteName('catalog');
        $specific->setStaticRouteParams(['section' => 'books']);
        $specific->setLabel('Books');
        $specific->setLinkEnabled(true);

        $ref = new ReflectionProperty(BreadcrumbItem::class, 'id');
        $ref->setValue($generic, 1);
        $ref->setValue($specific, 2);

        $refC = new ReflectionProperty(BreadcrumbCollection::class, 'id');
        $refC->setValue($collection, 1);

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$generic, $specific]);

        $urlResolver = $this->createMock(BreadcrumbUrlResolverInterface::class);
        $urlResolver->method('resolve')->willReturn(['/c', []]);

        $request = Request::create('/catalog/books');
        $request->attributes->set('_route', 'catalog');
        $request->attributes->set('_route_params', ['section' => 'books']);

        $stack = new RequestStack();
        $stack->push($request);

        $loader = new BreadcrumbLoader($colRepo, $itemRepo, $urlResolver, $stack, 'en', null, 60);
        $view = $loader->loadTrailView('default', '');

        self::assertCount(1, $view->nodes);
        self::assertSame('Books', $view->nodes[0]->label);
    }

    public function testLoadTrailViewReturnsEmptyNodesWhenNoRequest(): void
    {
        $collection = new BreadcrumbCollection();
        $collection->setCode('default');
        $collection->setContextKey('');
        $collection->setHomeIcon('home-icon');

        $refC = new ReflectionProperty(BreadcrumbCollection::class, 'id');
        $refC->setValue($collection, 1);

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $itemRepo,
            $this->createMock(BreadcrumbUrlResolverInterface::class),
            new RequestStack(),
            'en',
            null,
            60,
        );

        $view = $loader->loadTrailView('default', '');

        self::assertSame([], $view->nodes);
        self::assertSame('home-icon', $view->homeIcon);
    }

    public function testLoadTrailViewReturnsEmptyWhenNoRouteOnRequest(): void
    {
        $collection = $this->collectionWithId(1);
        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);

        $request = Request::create('/');
        $stack = new RequestStack();
        $stack->push($request);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $this->createMock(BreadcrumbItemRepository::class),
            $this->createMock(BreadcrumbUrlResolverInterface::class),
            $stack,
            'en',
            null,
            60,
        );

        self::assertSame([], $loader->loadTrailView('default', '')->nodes);
    }

    public function testLoadTrailViewUsesTranslationForLocale(): void
    {
        $collection = $this->collectionWithId(1);
        $item = $this->itemWithId(1, $collection, null, 'page', null);
        $item->setTranslations(['es' => 'Página ES', 'en' => 'Page EN']);

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$item]);

        $urlResolver = $this->createMock(BreadcrumbUrlResolverInterface::class);
        $urlResolver->method('resolve')->willReturn([null, []]);

        $request = Request::create('/page');
        $request->setLocale('es');
        $request->attributes->set('_route', 'page');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $loader = new BreadcrumbLoader($colRepo, $itemRepo, $urlResolver, $stack, 'en', null, 60);
        $view = $loader->loadTrailView('default', '');

        self::assertSame('Página ES', $view->nodes[0]->label);
    }

    public function testLoadTrailViewFallsBackToDefaultLocaleTranslation(): void
    {
        $collection = $this->collectionWithId(1);
        $item = $this->itemWithId(1, $collection, null, 'page', 'Plain');
        $item->setTranslations(['en' => 'Page EN']);

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$item]);

        $urlResolver = $this->createMock(BreadcrumbUrlResolverInterface::class);
        $urlResolver->method('resolve')->willReturn([null, []]);

        $request = Request::create('/page');
        $request->setLocale('fr');
        $request->attributes->set('_route', 'page');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $loader = new BreadcrumbLoader($colRepo, $itemRepo, $urlResolver, $stack, 'en', null, 60);
        $view = $loader->loadTrailView('default', '');

        self::assertSame('Page EN', $view->nodes[0]->label);
    }

    public function testLoadTrailViewUsesCacheHitAndSkipsRepository(): void
    {
        $collection = $this->collectionWithId(10);
        $cachedRows = [[
            'id' => 1,
            'parent_id' => null,
            'route_name' => 'home',
            'static_params' => [],
            'dynamic_keys' => null,
            'link_enabled' => false,
            'label' => 'Cached',
            'translations' => [],
            'icon' => null,
        ]];

        $cacheItem = $this->createMock(CacheItemInterface::class);
        $cacheItem->method('isHit')->willReturn(true);
        $cacheItem->method('get')->willReturn($cachedRows);

        $cachePool = $this->createMock(CacheItemPoolInterface::class);
        $cachePool->expects(self::once())->method('getItem')->willReturn($cacheItem);
        $cachePool->expects(self::never())->method('save');

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);

        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->expects(self::never())->method('findAllForCollection');

        $request = Request::create('/');
        $request->attributes->set('_route', 'home');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $itemRepo,
            $this->createMock(BreadcrumbUrlResolverInterface::class),
            $stack,
            'en',
            $cachePool,
            120,
        );

        $view = $loader->loadTrailView('default', '');

        self::assertSame('Cached', $view->nodes[0]->label);
    }

    public function testLoadTrailViewPopulatesCacheOnMiss(): void
    {
        $collection = $this->collectionWithId(10);
        $item = $this->itemWithId(1, $collection, null, 'home', 'Fresh');
        $item->setLinkEnabled(false);

        $cacheItem = $this->createMock(CacheItemInterface::class);
        $cacheItem->method('isHit')->willReturn(false);
        $cacheItem->expects(self::once())->method('set')->with(self::isArray());
        $cacheItem->expects(self::once())->method('expiresAfter')->with(30);

        $cachePool = $this->createMock(CacheItemPoolInterface::class);
        $cachePool->expects(self::exactly(2))->method('getItem')->willReturn($cacheItem);
        $cachePool->expects(self::once())->method('save')->with($cacheItem);

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$item]);

        $request = Request::create('/');
        $request->attributes->set('_route', 'home');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $itemRepo,
            $this->createMock(BreadcrumbUrlResolverInterface::class),
            $stack,
            'en',
            $cachePool,
            30,
        );

        self::assertSame('Fresh', $loader->loadTrailView('default', '')->nodes[0]->label);
    }

    public function testCacheLifetimeIsAskedFromTheSettingsPortOnEveryWrite(): void
    {
        $collection = $this->collectionWithId(10);
        $item = $this->itemWithId(1, $collection, null, 'home', 'Fresh');
        $item->setLinkEnabled(false);

        $lifetimes = [];
        $cacheItem = $this->createMock(CacheItemInterface::class);
        $cacheItem->method('isHit')->willReturn(false);
        $cacheItem->method('expiresAfter')->willReturnCallback(static function (mixed $ttl) use (&$lifetimes, $cacheItem): CacheItemInterface {
            $lifetimes[] = $ttl;

            return $cacheItem;
        });
        $cachePool = $this->createMock(CacheItemPoolInterface::class);
        $cachePool->method('getItem')->willReturn($cacheItem);

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$item]);

        $request = Request::create('/');
        $request->attributes->set('_route', 'home');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $provider = new MutableConfigProvider(new BreadcrumbKitConfig(45, 4096));
        $loader = new BreadcrumbLoader($colRepo, $itemRepo, $this->createMock(BreadcrumbUrlResolverInterface::class), $stack, 'en', $cachePool, 30, settings: $provider);

        $loader->loadTrailView('default', '');
        // An admin saves another value: the very next write uses it, the loader is not rebuilt (worker mode).
        $provider->config = new BreadcrumbKitConfig(99, 4096);
        $loader->loadTrailView('default', '');

        self::assertSame([45, 99], $lifetimes, 'the port wins over the constructor value (30)');
        self::assertSame(2, $provider->calls);
    }

    public function testFindMatchingItemForCurrentRequestReturnsEntity(): void
    {
        $collection = $this->collectionWithId(1);
        $entity = $this->itemWithId(42, $collection, null, 'page', 'Page');

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$entity]);
        $itemRepo->expects(self::once())->method('find')->with(42)->willReturn($entity);

        $request = Request::create('/page');
        $request->attributes->set('_route', 'page');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $itemRepo,
            $this->createMock(BreadcrumbUrlResolverInterface::class),
            $stack,
            'en',
            null,
            60,
        );

        self::assertSame($entity, $loader->findMatchingItemForCurrentRequest('default', ''));
    }

    public function testFindMatchingItemForCurrentRequestReturnsNullWithoutRequest(): void
    {
        $loader = new BreadcrumbLoader(
            $this->createMock(BreadcrumbCollectionRepository::class),
            $this->createMock(BreadcrumbItemRepository::class),
            $this->createMock(BreadcrumbUrlResolverInterface::class),
            new RequestStack(),
            'en',
            null,
            60,
        );

        self::assertNull($loader->findMatchingItemForCurrentRequest('default'));
    }

    public function testProfilerRecorderIsCalledOnLoad(): void
    {
        $collection = $this->collectionWithId(1);
        $item = $this->itemWithId(1, $collection, null, 'home', 'Home');
        $item->setLinkEnabled(false);

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$item]);

        $request = Request::create('/');
        $request->attributes->set('_route', 'home');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $profiler = new BreadcrumbProfilerRecorder($stack, debug: true);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $itemRepo,
            $this->createMock(BreadcrumbUrlResolverInterface::class),
            $stack,
            'en',
            null,
            60,
            $profiler,
        );

        $loader->loadTrailView('default', '');

        /** @var list<array<string, mixed>> $log */
        $log = $request->attributes->get(BreadcrumbProfilerRecorder::REQUEST_ATTRIBUTE);
        self::assertCount(1, $log);
        self::assertSame('ok', $log[0]['status']);
        self::assertSame('home', $log[0]['matchedItemRoute']);
    }

    public function testLoadTrailViewReturnsEmptyWhenNoItemMatch(): void
    {
        $collection = $this->collectionWithId(1);
        $item = $this->itemWithId(1, $collection, null, 'other', 'Other');

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$item]);

        $request = Request::create('/');
        $request->attributes->set('_route', 'home');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $profiler = new BreadcrumbProfilerRecorder($stack, debug: true);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $itemRepo,
            $this->createMock(BreadcrumbUrlResolverInterface::class),
            $stack,
            'en',
            null,
            60,
            $profiler,
        );

        self::assertSame([], $loader->loadTrailView('default', '')->nodes);

        /** @var list<array<string, mixed>> $log */
        $log = $request->attributes->get(BreadcrumbProfilerRecorder::REQUEST_ATTRIBUTE);
        self::assertSame('no_item_match', $log[0]['status']);
    }

    public function testLoadTrailViewHidesSingleRootOnCurrentPageWhenConfigured(): void
    {
        $collection = $this->collectionWithId(1);
        $collection->setHomeIcon('⌂');
        $item = $this->itemWithId(1, $collection, null, 'app_home', 'Home');
        $item->setLinkEnabled(true);

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$item]);

        $request = Request::create('/');
        $request->attributes->set('_route', 'app_home');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $urlResolver = $this->createMock(BreadcrumbUrlResolverInterface::class);
        $urlResolver->method('resolve')->willReturn(['/', []]);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $itemRepo,
            $urlResolver,
            $stack,
            'en',
            null,
            60,
            null,
            true,
        );

        $view = $loader->loadTrailView('default', '');

        self::assertSame([], $view->nodes);
        self::assertSame('⌂', $view->homeIcon);
        self::assertTrue($view->homeIconReplacesLabel);
    }

    public function testLoadTrailViewKeepsSingleRootWhenHideDisabled(): void
    {
        $collection = $this->collectionWithId(1);
        $item = $this->itemWithId(1, $collection, null, 'app_home', 'Home');
        $item->setLinkEnabled(false);

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$item]);

        $request = Request::create('/');
        $request->attributes->set('_route', 'app_home');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $itemRepo,
            $this->createMock(BreadcrumbUrlResolverInterface::class),
            $stack,
            'en',
            null,
            60,
            null,
            false,
        );

        self::assertCount(1, $loader->loadTrailView('default', '')->nodes);
    }

    public function testLoadTrailViewMatchesPathPatternWithWildcardRoute(): void
    {
        $collection = $this->collectionWithId(3);
        $item = $this->itemWithId(7, $collection, null, '*', 'Shop');
        $item->setPathPattern('^/shop/.+');

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$item]);

        $request = Request::create('/shop/shoes');
        $request->attributes->set('_route', 'shop_show');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $itemRepo,
            $this->createMock(BreadcrumbUrlResolverInterface::class),
            $stack,
            'en',
        );

        $view = $loader->loadTrailView('default', '');
        self::assertCount(1, $view->nodes);
        self::assertSame('Shop', $view->nodes[0]->label);
    }

    public function testLoadTrailViewMatchesRequestAttributes(): void
    {
        $collection = $this->collectionWithId(5);
        $item = $this->itemWithId(9, $collection, null, 'app_tenant', 'Tenant');
        $item->setMatchAttributes(['tenant' => 'acme']);

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$item]);

        $request = Request::create('/t');
        $request->attributes->set('_route', 'app_tenant');
        $request->attributes->set('_route_params', []);
        $request->attributes->set('tenant', 'acme');
        $stack = new RequestStack();
        $stack->push($request);

        $urlResolver = $this->createMock(BreadcrumbUrlResolverInterface::class);
        $urlResolver->method('resolve')->willReturn(['/t', []]);

        $loader = new BreadcrumbLoader($colRepo, $itemRepo, $urlResolver, $stack, 'en');
        self::assertSame('Tenant', $loader->loadTrailView('default', '')->nodes[0]->label);
    }

    public function testWildcardRouteWithoutConstraintsDoesNotMatch(): void
    {
        $collection = $this->collectionWithId(6);
        $item = $this->itemWithId(10, $collection, null, '*', 'Bad');

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$item]);

        $request = Request::create('/');
        $request->attributes->set('_route', 'home');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $itemRepo,
            $this->createMock(BreadcrumbUrlResolverInterface::class),
            $stack,
            'en',
        );
        self::assertSame([], $loader->loadTrailView('default', '')->nodes);
    }

    public function testPathPatternMismatchAndInvalidRegexYieldEmptyTrail(): void
    {
        $collection = $this->collectionWithId(11);
        $item = $this->itemWithId(20, $collection, null, '*', 'X');
        $item->setPathPattern('^/nope');

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$item]);

        $request = Request::create('/shop');
        $request->attributes->set('_route', 'r');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $itemRepo,
            $this->createMock(BreadcrumbUrlResolverInterface::class),
            $stack,
            'en',
        );
        self::assertSame([], $loader->loadTrailView('default', '')->nodes);

        $item->setPathPattern('('); // invalid PCRE
        self::assertSame([], $loader->loadTrailView('default', '')->nodes);
    }

    public function testMatchAttributesMismatchYieldsEmptyTrail(): void
    {
        $collection = $this->collectionWithId(12);
        $item = $this->itemWithId(21, $collection, null, 'r', 'X');
        $item->setMatchAttributes(['tenant' => 'acme']);

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$item]);

        $request = Request::create('/');
        $request->attributes->set('_route', 'r');
        $request->attributes->set('_route_params', []);
        $request->attributes->set('tenant', 'other');
        $stack = new RequestStack();
        $stack->push($request);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $itemRepo,
            $this->createMock(BreadcrumbUrlResolverInterface::class),
            $stack,
            'en',
        );
        self::assertSame([], $loader->loadTrailView('default', '')->nodes);
    }

    public function testLoadTrailViewDispatchesEnricherEvent(): void
    {
        $collection = $this->collectionWithId(4);
        $item = $this->itemWithId(8, $collection, null, 'home', 'Home');

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn([$item]);

        $request = Request::create('/');
        $request->attributes->set('_route', 'home');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $dispatcher = new EventDispatcher();
        $dispatcher->addListener(
            BreadcrumbTrailBuiltEvent::class,
            static function (BreadcrumbTrailBuiltEvent $event): void {
                $view = $event->getView();
                $nodes = $view->nodes;
                if ([] === $nodes) {
                    return;
                }
                $first = $nodes[0];
                $nodes[0] = new BreadcrumbNode(
                    label: $first->label.'!',
                    url: $first->url,
                    linkEnabled: $first->linkEnabled,
                    current: $first->current,
                    icon: $first->icon,
                    routeParams: $first->routeParams,
                );
                $event->setView(new BreadcrumbTrailView(
                    $nodes,
                    $view->homeIcon,
                    $view->separatorIcon,
                    $view->classList,
                    $view->classItem,
                    $view->classSeparator,
                    $view->classCurrent,
                    $view->responsiveConfig,
                    $view->homeIconReplacesLabel,
                ));
            },
        );

        $urlResolver = $this->createMock(BreadcrumbUrlResolverInterface::class);
        $urlResolver->method('resolve')->willReturn(['/', []]);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $itemRepo,
            $urlResolver,
            $stack,
            'en',
            null,
            60,
            null,
            false,
            true,
            null,
            $dispatcher,
        );

        self::assertSame('Home!', $loader->loadTrailView('default', '')->nodes[0]->label);
    }

    public function testCollapseUsesGlobalDefaultWithoutCollectionOverride(): void
    {
        $view = $this->collapseTrail(null, new BreadcrumbCollapse(true, 4, '48rem'));

        self::assertCount(4, $view->nodes);
        self::assertEquals(new BreadcrumbCollapse(true, 4, '48rem'), $view->collapse);
        self::assertTrue($view->isCollapsible());
    }

    public function testCollapseDefaultsToDisabledWhenNotWired(): void
    {
        $view = $this->collapseTrail(['breakpoint' => 768]);

        self::assertEquals(new BreadcrumbCollapse(), $view->collapse);
        self::assertFalse($view->isCollapsible());
    }

    public function testCollectionOverrideEnablesAndMerges(): void
    {
        $view = $this->collapseTrail(['collapse' => ['min_items' => 5, 'breakpoint' => '36em']], new BreadcrumbCollapse(true));

        self::assertEquals(new BreadcrumbCollapse(true, 5, '36em'), $view->collapse);
        self::assertFalse($view->isCollapsible(), '4 crumbs < min_items 5');

        $on = $this->collapseTrail(['collapse' => true]);
        self::assertTrue($on->collapse->enabled);
        self::assertTrue($on->isCollapsible());
    }

    public function testCollectionOverrideDisables(): void
    {
        $view = $this->collapseTrail(['collapse' => false], new BreadcrumbCollapse(true));

        self::assertFalse($view->collapse->enabled);
        self::assertFalse($view->isCollapsible());
    }

    public function testEmptyViewCarriesTheCollapseSettings(): void
    {
        $collection = $this->collectionWithId(1);
        $collection->setResponsiveConfig(['collapse' => true]);
        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);

        $loader = new BreadcrumbLoader(
            $colRepo,
            $this->createMock(BreadcrumbItemRepository::class),
            $this->createMock(BreadcrumbUrlResolverInterface::class),
            new RequestStack(),
            'en',
        );

        $view = $loader->loadTrailView('default');

        self::assertSame([], $view->nodes);
        self::assertTrue($view->collapse->enabled);
        self::assertFalse($view->isCollapsible());
    }

    /**
     * Home → Section → Topic → Page (current), collection responsiveConfig as given.
     *
     * @param array<string, mixed>|null $responsive
     */
    private function collapseTrail(?array $responsive, ?BreadcrumbCollapse $global = null): BreadcrumbTrailView
    {
        $collection = $this->collectionWithId(1);
        $collection->setResponsiveConfig($responsive);
        $items = [];
        $parent = null;
        foreach (['home' => 'Home', 'section' => 'Section', 'topic' => 'Topic', 'page' => 'Page'] as $route => $label) {
            $parent = $this->itemWithId(\count($items) + 1, $collection, $parent, $route, $label);
            $items[] = $parent;
        }

        $colRepo = $this->createMock(BreadcrumbCollectionRepository::class);
        $colRepo->method('findOneByCodeAndContextKey')->willReturn($collection);
        $itemRepo = $this->createMock(BreadcrumbItemRepository::class);
        $itemRepo->method('findAllForCollection')->willReturn($items);

        $request = Request::create('/page');
        $request->attributes->set('_route', 'page');
        $request->attributes->set('_route_params', []);
        $stack = new RequestStack();
        $stack->push($request);

        $urlResolver = $this->createMock(BreadcrumbUrlResolverInterface::class);
        $urlResolver->method('resolve')->willReturn(['/x', []]);

        $arguments = [$colRepo, $itemRepo, $urlResolver, $stack, 'en'];
        $loader = null === $global
            ? new BreadcrumbLoader(...$arguments)
            : new BreadcrumbLoader(...$arguments, defaultCollapse: $global);

        return $loader->loadTrailView('default');
    }

    private function collectionWithId(int $id): BreadcrumbCollection
    {
        $collection = new BreadcrumbCollection();
        $collection->setCode('default');
        $collection->setContextKey('');

        $ref = new ReflectionProperty(BreadcrumbCollection::class, 'id');
        $ref->setValue($collection, $id);

        return $collection;
    }

    private function itemWithId(
        int $id,
        BreadcrumbCollection $collection,
        ?BreadcrumbItem $parent,
        string $route,
        ?string $label,
    ): BreadcrumbItem {
        $item = new BreadcrumbItem();
        $item->setCollection($collection);
        $item->setParent($parent);
        $item->setRouteName($route);
        $item->setLabel($label);

        $ref = new ReflectionProperty(BreadcrumbItem::class, 'id');
        $ref->setValue($item, $id);

        return $item;
    }
}
