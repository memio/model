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

namespace spec\Memio\Model;

use PhpSpec\ObjectBehavior;

class HookSpec extends ObjectBehavior
{
    function let(): void
    {
        $this->beConstructedWith('get');
    }

    function it_has_a_name(): void
    {
        $this->name->shouldBe('get');
    }

    function it_can_have_a_body(): void
    {
        $body = '            return ucfirst($this->name);';

        $this->body->shouldBe('');
        $this->setBody($body);
        $this->body->shouldBe($body);
    }
}
