<?php

declare(strict_types=1);

namespace Dboppch\ContaoRandomPageBundle;

use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\CoreBundle\Security\ContaoCorePermissions;
use Contao\PageModel;
use Contao\StringUtil;
use Symfony\Bundle\SecurityBundle\Security;

final class RandomPageResolver
{
    public function __construct(
        private readonly ContaoFramework $framework,
        private readonly Security $security,
    ) {
    }

    public function resolve(PageModel $randomPage): PageModel|null
    {
        $pageAdapter = $this->framework->getAdapter(PageModel::class);
        $stringAdapter = $this->framework->getAdapter(StringUtil::class);

        if (RandomPageType::MODE_CHILDREN === $randomPage->dboppchRandomPageMode) {
            $parentId = $this->normalizeId($randomPage->dboppchRandomPageParent) ?? 0;
            $candidates = $pageAdapter->findPublishedRegularByPid($parentId);
        } else {
            $pageIds = [];
            $configuredPageIds = $stringAdapter->deserialize($randomPage->dboppchRandomPages, true);

            foreach ($configuredPageIds as $configuredPageId) {
                if (null !== $pageId = $this->normalizeId($configuredPageId)) {
                    $pageIds[] = $pageId;
                }
            }

            $candidates = $pageAdapter->findPublishedRegularByIds($pageIds);
        }

        if (null === $candidates) {
            return null;
        }

        $randomPage->loadDetails();
        $eligiblePages = [];

        foreach ($candidates as $candidate) {
            if ((int) $candidate->id === (int) $randomPage->id || 'regular' !== $candidate->type) {
                continue;
            }

            $candidate->loadDetails();

            if ((int) $candidate->rootId !== (int) $randomPage->rootId) {
                continue;
            }

            if ($candidate->protected && !$this->security->isGranted(ContaoCorePermissions::MEMBER_IN_GROUPS, $candidate->groups)) {
                continue;
            }

            $eligiblePages[] = $candidate;
        }

        if ([] === $eligiblePages) {
            return null;
        }

        return $eligiblePages[random_int(0, \count($eligiblePages) - 1)];
    }

    private function normalizeId(mixed $value): int|null
    {
        if (\is_int($value)) {
            return $value;
        }

        if (\is_string($value) && ctype_digit($value)) {
            return (int) $value;
        }

        return null;
    }
}
