<?php

declare(strict_types=1);

namespace Dboppch\ContaoRandomPageBundle\Controller\Page;

use Contao\CoreBundle\DependencyInjection\Attribute\AsPage;
use Contao\CoreBundle\Routing\ContentUrlGenerator;
use Contao\PageModel;
use Dboppch\ContaoRandomPageBundle\RandomPageResolver;
use Dboppch\ContaoRandomPageBundle\RandomPageType;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

#[AsPage(type: RandomPageType::NAME, path: '', contentComposition: false)]
final class RandomPageController
{
    public function __construct(
        private readonly RandomPageResolver $resolver,
        private readonly ContentUrlGenerator $urlGenerator,
    ) {
    }

    public function __invoke(PageModel $pageModel): Response
    {
        $targetPage = $this->resolver->resolve($pageModel);

        if (null === $targetPage) {
            throw new NotFoundHttpException('No eligible target page is configured for this random page.');
        }

        $url = $this->urlGenerator->generate($targetPage, [], UrlGeneratorInterface::ABSOLUTE_URL);
        $response = new RedirectResponse($url, Response::HTTP_FOUND);
        $response->headers->set('Cache-Control', 'no-store, private');
        $response->headers->set('X-Robots-Tag', 'noindex');

        return $response;
    }
}
