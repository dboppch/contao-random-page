<?php

declare(strict_types=1);

namespace Dboppch\ContaoRandomPageBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

final class ContaoRandomPageBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
