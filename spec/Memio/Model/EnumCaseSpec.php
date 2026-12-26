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

use Memio\Model\Attribute;
use PhpSpec\ObjectBehavior;

class EnumCaseSpec extends ObjectBehavior
{
    const NAME = 'MyCase';
    const VALUE = "'my string value'";

    function let(): void
    {
        $this->beConstructedWith(self::NAME, self::VALUE);
    }

    function it_has_a_name(): void
    {
        $this->name->shouldBe(self::NAME);
    }

    function it_can_have_a_value(): void
    {
        $this->value->shouldBe(self::VALUE);
    }

    function it_can_have_no_value(): void
    {
        $this->beConstructedWith(self::NAME);

        $this->value->shouldBe(null);
    }

    function it_can_have_attributes(Attribute $attribute): void
    {
        $this->attributes->shouldBe([]);
        $this->addAttribute($attribute);
        $this->attributes->shouldBe([$attribute]);
        $this->removeAttributes();
        $this->attributes->shouldBe([]);
    }
}
