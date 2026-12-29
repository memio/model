<?php

declare(strict_types=1);

/*
 * This file is part of the memio/model package.
 *
 * (c) Loïc Faugeron <faugeron.loic@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Memio\Model;

/**
 * A PHP Property Hook, named "get" or "set".
 *
 * @api
 */
class Hook
{
    public string $body = '';

    /**
     * @api
     */
    public function __construct(public string $name)
    {
    }

    /**
     * @api
     */
    public function setBody(string $body): self
    {
        $this->body = $body;

        return $this;
    }
}
