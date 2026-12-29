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
use Memio\Model\Hook;
use Memio\Model\Phpdoc\PropertyPhpdoc;
use PhpSpec\ObjectBehavior;

class PropertySpec extends ObjectBehavior
{
    const NAME = 'dateTime';

    function let(): void
    {
        $this->beConstructedWith(self::NAME);
    }

    function it_has_a_name(): void
    {
        $this->name->shouldBe(self::NAME);
    }

    function it_can_have_phpdoc(PropertyPhpdoc $phpdoc): void
    {
        $this->propertyPhpdoc->shouldBe(null);
        $this->setPhpdoc($phpdoc);
        $this->propertyPhpdoc->shouldBe($phpdoc);
    }

    function it_has_visibility(): void
    {
        $this->visibility->shouldBe('private');

        $this->makePublic();
        $this->visibility->shouldBe('public');

        $this->makeProtected();
        $this->visibility->shouldBe('protected');

        $this->makePrivate();
        $this->visibility->shouldBe('private');
    }

    function it_can_have_staticness(): void
    {
        $this->isStatic->shouldBe(false);

        $this->makeStatic();
        $this->isStatic->shouldBe(true);

        $this->removeStatic();
        $this->isStatic->shouldBe(false);
    }

    function it_can_have_a_type(): void
    {
        $this->type->shouldBe(null);

        $this->setType('int');
        $this->type->name->shouldBe('int');

        $this->removeType();
        $this->type->shouldBe(null);
    }

    function it_can_have_a_default_value(): void
    {
        $this->defaultValue->shouldBe(null);
        $this->setDefaultValue('null');
        $this->defaultValue->shouldBe('null');
    }

    function it_can_have_attributes(Attribute $attribute): void
    {
        $this->attributes->shouldBe([]);
        $this->addAttribute($attribute);
        $this->attributes->shouldBe([$attribute]);
        $this->removeAttributes();
        $this->attributes->shouldBe([]);
    }

    function it_can_be_readonly(): void
    {
        $this->isReadonly->shouldBe(false);
        $this->makeReadonly();
        $this->isReadonly->shouldBe(true);
        $this->removeReadonly();
        $this->isReadonly->shouldBe(false);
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

    function it_can_be_final(): void
    {
        $this->isFinal->shouldBe(false);
        $this->makeFinal();
        $this->isFinal->shouldBe(true);
        $this->removeFinal();
        $this->isFinal->shouldBe(false);
    }

    function it_can_have_hooks(): void
    {
        $hook = new Hook('get');

        $this->hooks->shouldBe([]);
        $this->addHook($hook);
        $this->hooks->shouldBe([$hook]);
    }
}
