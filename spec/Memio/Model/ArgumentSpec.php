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

class ArgumentSpec extends ObjectBehavior
{
    function let(): void
    {
        $this->beConstructedWith('array', 'lines');
    }

    function it_has_a_type(): void
    {
        $this->type->name->shouldBe('array');
    }

    function it_has_a_name(): void
    {
        $this->name->shouldBe('lines');
    }

    function it_can_have_default_value(): void
    {
        $this->defaultValue->shouldBe(null);

        $this->setDefaultValue('null');
        $this->defaultValue->shouldBe('null');

        $this->removeDefaultValue();
        $this->defaultValue->shouldBe(null);
    }

    function it_can_be_variadic(): void
    {
        $this->isVariadic()->shouldBe(false);

        $this->makeVariadic();
        $this->isVariadic()->shouldBe(true);

        $this->removeVariadic();
        $this->isVariadic()->shouldBe(false);
    }

    function it_can_have_attributes(Attribute $attribute): void
    {
        $this->attributes->shouldBe([]);
        $this->addAttribute($attribute);
        $this->attributes->shouldBe([$attribute]);
        $this->removeAttributes();
        $this->attributes->shouldBe([]);
    }

    function it_can_have_visibility(): void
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

    function it_can_be_readonly(): void
    {
        $this->isReadonly->shouldBe(false);
        $this->makeReadonly();
        $this->isReadonly->shouldBe(true);
        $this->removeReadonly();
        $this->isReadonly->shouldBe(false);
    }

    function it_is_promoted_if_it_has_a_visibility_or_is_readonly(): void
    {
        $this->isPromoted()->shouldBe(false);
        $this->makePrivate();
        $this->isPromoted()->shouldBe(true);
        $this->removeVisibility();
        $this->makeReadonly();
        $this->isPromoted()->shouldBe(true);
    }

    function it_can_have_a_set_visibility(): void
    {
        $this->setVisibility->shouldBe('');
        $this->makePublicSet();
        $this->setVisibility->shouldBe('public');
        $this->makeProtectedSet();
        $this->setVisibility->shouldBe('protected');
        $this->makePrivateSet();
        $this->setVisibility->shouldBe('private');
        $this->removeSetVisibility();
        $this->setVisibility->shouldBe('');
    }

    function it_is_promoted_when_it_has_a_set_visibility(): void
    {
        $this->isPromoted()->shouldBe(false);
        $this->makePrivateSet();
        $this->isPromoted()->shouldBe(true);
    }
}
