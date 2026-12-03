<?php

declare(strict_types=1);

namespace Dboppch\ContaoRandomPageBundle\Tests;

use Contao\PageModel;

final class PageModelStub extends PageModel
{
    /**
     * @param array<string, mixed> $data
     */
    public function __construct(array $data)
    {
        $this->arrData = $data;
    }

    public function loadDetails(): self
    {
        return $this;
    }
}
