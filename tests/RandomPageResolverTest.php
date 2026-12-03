<?php

declare(strict_types=1);

namespace Dboppch\ContaoRandomPageBundle\Tests;

use Contao\CoreBundle\Framework\Adapter;
use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\CoreBundle\Security\ContaoCorePermissions;
use Contao\PageModel;
use Contao\StringUtil;
use Dboppch\ContaoRandomPageBundle\RandomPageResolver;
use Dboppch\ContaoRandomPageBundle\RandomPageType;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;

final class RandomPageResolverTest extends TestCase
{
    public function testResolvesEligibleSelectedPage(): void
    {
        $randomPage = $this->createPage([
            'id' => 1,
            'rootId' => 10,
            'dboppchRandomPageMode' => RandomPageType::MODE_PAGES,
            'dboppchRandomPages' => serialize([1, 2, 3, 4, 5]),
        ]);

        $samePage = $this->createPage(['id' => 1, 'type' => 'regular', 'rootId' => 10, 'protected' => false]);
        $nonRegular = $this->createPage(['id' => 2, 'type' => 'redirect', 'rootId' => 10, 'protected' => false]);
        $otherRoot = $this->createPage(['id' => 3, 'type' => 'regular', 'rootId' => 20, 'protected' => false]);
        $protected = $this->createPage(['id' => 4, 'type' => 'regular', 'rootId' => 10, 'protected' => true, 'groups' => [99]]);
        $eligible = $this->createPage(['id' => 5, 'type' => 'regular', 'rootId' => 10, 'protected' => false]);

        $pageAdapter = new CallableAdapter([
            'findPublishedRegularByIds' => static function (array $ids) use ($samePage, $nonRegular, $otherRoot, $protected, $eligible): array {
                self::assertSame([1, 2, 3, 4, 5], $ids);

                return [$samePage, $nonRegular, $otherRoot, $protected, $eligible];
            },
        ]);
        $stringAdapter = new CallableAdapter([
            'deserialize' => static function (string $value, bool $forceArray): array {
                self::assertTrue($forceArray);

                return unserialize($value, ['allowed_classes' => false]);
            },
        ]);
        $security = $this->createMock(Security::class);
        $security
            ->expects(self::once())
            ->method('isGranted')
            ->with(ContaoCorePermissions::MEMBER_IN_GROUPS, [99])
            ->willReturn(false)
        ;

        $resolver = new RandomPageResolver($this->createFramework($pageAdapter, $stringAdapter), $security);

        self::assertSame($eligible, $resolver->resolve($randomPage));
    }

    public function testResolvesDirectChildPage(): void
    {
        $randomPage = $this->createPage([
            'id' => 1,
            'rootId' => 10,
            'dboppchRandomPageMode' => RandomPageType::MODE_CHILDREN,
            'dboppchRandomPageParent' => 42,
        ]);
        $eligible = $this->createPage(['id' => 5, 'type' => 'regular', 'rootId' => 10, 'protected' => false]);

        $pageAdapter = new CallableAdapter([
            'findPublishedRegularByPid' => static function (int $parentId) use ($eligible): array {
                self::assertSame(42, $parentId);

                return [$eligible];
            },
        ]);
        $security = $this->createMock(Security::class);
        $security->expects(self::never())->method('isGranted');

        $resolver = new RandomPageResolver(
            $this->createFramework($pageAdapter, new CallableAdapter([])),
            $security,
        );

        self::assertSame($eligible, $resolver->resolve($randomPage));
    }

    public function testResolvesProtectedPageForAuthorizedMember(): void
    {
        $randomPage = $this->createPage([
            'id' => 1,
            'rootId' => 10,
            'dboppchRandomPageMode' => RandomPageType::MODE_PAGES,
            'dboppchRandomPages' => serialize([2]),
        ]);
        $protected = $this->createPage([
            'id' => 2,
            'type' => 'regular',
            'rootId' => 10,
            'protected' => true,
            'groups' => [99],
        ]);

        $pageAdapter = new CallableAdapter([
            'findPublishedRegularByIds' => static fn (array $ids): array => [$protected],
        ]);
        $stringAdapter = new CallableAdapter([
            'deserialize' => static fn (string $value, bool $forceArray): array => unserialize($value, ['allowed_classes' => false]),
        ]);
        $security = $this->createMock(Security::class);
        $security
            ->expects(self::once())
            ->method('isGranted')
            ->with(ContaoCorePermissions::MEMBER_IN_GROUPS, [99])
            ->willReturn(true)
        ;

        $resolver = new RandomPageResolver($this->createFramework($pageAdapter, $stringAdapter), $security);

        self::assertSame($protected, $resolver->resolve($randomPage));
    }

    public function testReturnsNullWithoutCandidates(): void
    {
        $randomPage = $this->createPage([
            'id' => 1,
            'dboppchRandomPageMode' => RandomPageType::MODE_PAGES,
            'dboppchRandomPages' => serialize([]),
        ]);
        $pageAdapter = new CallableAdapter([
            'findPublishedRegularByIds' => static fn (array $ids): null => null,
        ]);
        $stringAdapter = new CallableAdapter([
            'deserialize' => static fn (string $value, bool $forceArray): array => [],
        ]);

        $resolver = new RandomPageResolver(
            $this->createFramework($pageAdapter, $stringAdapter),
            $this->createStub(Security::class),
        );

        self::assertNull($resolver->resolve($randomPage));
    }

    private function createFramework(Adapter $pageAdapter, Adapter $stringAdapter): ContaoFramework
    {
        $framework = $this->createStub(ContaoFramework::class);
        $framework
            ->method('getAdapter')
            ->willReturnMap([
                [PageModel::class, $pageAdapter],
                [StringUtil::class, $stringAdapter],
            ])
        ;

        return $framework;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createPage(array $data): PageModel
    {
        return new PageModelStub($data);
    }
}
