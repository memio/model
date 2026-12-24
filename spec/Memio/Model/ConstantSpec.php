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

class ConstantSpec extends ObjectBehavior
{
    const NAME = 'MY_CONSTANT';
    const VALUE = "'my string value'";

    function let(): void
    {
        $this->beConstructedWith(self::NAME, self::VALUE);
    }

    function it_has_a_name(): void
    {
        $this->name->shouldBe(self::NAME);
    }

    function it_has_a_value(): void
    {
        $this->value->shouldBe(self::VALUE);
    }

    function it_can_have_attributes(Attribute $attribute): void
    {
        $this->attributes->shouldBe([]);
        $this->addAttribute($attribute);
        $this->attributes->shouldBe([$attribute]);
        $this->removeAttributes();
        $this->attributes->shouldBe([]);
    }

    function it_can_have_a_type(): void
    {
        $this->type->shouldBe(null);
        $this->setType('?string');
        $this->type->getName()->shouldBe('string');
        $this->type->isNullable()->shouldBe(true);
        $this->removeType();
        $this->type->shouldBe(null);
    }

    function it_can_be_final(): void
    {
        $this->isFinal->shouldBe(false);
        $this->makeFinal();
        $this->isFinal->shouldBe(true);
        $this->removeFinal();
        $this->isFinal->shouldBe(false);
    }

    function it_can_have_a_visibility(): void
    {
        $this->visibility->shouldBe('');
        $this->makePublic();
        $this->visibility->shouldBe('public');
        $this->makeProtected();
        $this->visibility->shouldBe('protected');
        $this->makePrivate();
        $this->visibility->shouldBe('private');
        $this->removeVisibility();
        $this->visibility->shouldBe('');
    }
}
