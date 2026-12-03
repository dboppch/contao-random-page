<?php

declare(strict_types=1);

namespace Dboppch\ContaoRandomPageBundle\Tests;

use Contao\CoreBundle\Framework\Adapter;

final class CallableAdapter extends Adapter
{
    /**
     * @param array<string, callable> $callbacks
     */
    public function __construct(private readonly array $callbacks)
    {
        parent::__construct(\stdClass::class);
    }

    public function __call(string $name, array $arguments): mixed
    {
        if (!isset($this->callbacks[$name])) {
            throw new \BadMethodCallException(\sprintf('Unexpected adapter call "%s".', $name));
        }

        return ($this->callbacks[$name])(...$arguments);
    }
}
