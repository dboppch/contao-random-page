<?php

declare(strict_types=1);

namespace Dboppch\ContaoRandomPageBundle\Tests;

use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\CoreBundle\Routing\ContentUrlGenerator;
use Contao\PageModel;
use Contao\StringUtil;
use Dboppch\ContaoRandomPageBundle\Controller\Page\RandomPageController;
use Dboppch\ContaoRandomPageBundle\RandomPageResolver;
use Dboppch\ContaoRandomPageBundle\RandomPageType;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class RandomPageControllerTest extends TestCase
{
    public function testRedirectsWithoutCachingOrIndexing(): void
    {
        $page = $this->createPage([
            'id' => 1,
            'rootId' => 10,
            'dboppchRandomPageMode' => RandomPageType::MODE_PAGES,
            'dboppchRandomPages' => serialize([2]),
        ]);
        $target = $this->createPage(['id' => 2, 'type' => 'regular', 'rootId' => 10, 'protected' => false]);
        $resolver = $this->createResolver([$target]);

        $urlGenerator = $this->createMock(ContentUrlGenerator::class);
        $urlGenerator
            ->expects(self::once())
            ->method('generate')
            ->with($target, [], UrlGeneratorInterface::ABSOLUTE_URL)
            ->willReturn('https://example.com/target')
        ;

        $response = (new RandomPageController($resolver, $urlGenerator))($page);

        self::assertSame(Response::HTTP_FOUND, $response->getStatusCode());
        self::assertSame('https://example.com/target', $response->headers->get('Location'));
        self::assertTrue($response->headers->hasCacheControlDirective('no-store'));
        self::assertTrue($response->headers->hasCacheControlDirective('private'));
        self::assertSame('noindex', $response->headers->get('X-Robots-Tag'));
    }

    public function testThrowsNotFoundWithoutEligibleTarget(): void
    {
        $page = $this->createPage([
            'id' => 1,
            'dboppchRandomPageMode' => RandomPageType::MODE_PAGES,
            'dboppchRandomPages' => serialize([]),
        ]);
        $resolver = $this->createResolver(null);

        $controller = new RandomPageController(
            $resolver,
            $this->createStub(ContentUrlGenerator::class),
        );

        $this->expectException(NotFoundHttpException::class);

        $controller($page);
    }

    /**
     * @param list<PageModel>|null $candidates
     */
    private function createResolver(array|null $candidates): RandomPageResolver
    {
        $framework = $this->createStub(ContaoFramework::class);
        $framework
            ->method('getAdapter')
            ->willReturnMap([
                [
                    PageModel::class,
                    new CallableAdapter([
                        'findPublishedRegularByIds' => static fn (array $ids): array|null => $candidates,
                    ]),
                ],
                [
                    StringUtil::class,
                    new CallableAdapter([
                        'deserialize' => static fn (string $value, bool $forceArray): array => unserialize($value, ['allowed_classes' => false]),
                    ]),
                ],
            ])
        ;

        return new RandomPageResolver($framework, $this->createStub(Security::class));
    }

    /**
     * @param array<string, mixed> $data
     */
    private function createPage(array $data): PageModel
    {
        return new PageModelStub($data);
    }
}
