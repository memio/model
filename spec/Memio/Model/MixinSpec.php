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
use Memio\Model\Constant;
use Memio\Model\Method;
use Memio\Model\Mixin;
use Memio\Model\Phpdoc\StructurePhpdoc;
use Memio\Model\Property;
use Memio\Model\Structure;
use PhpSpec\ObjectBehavior;

class MixinSpec extends ObjectBehavior
{
    const FULLY_QUALIFIED_NAME = 'Vendor\Project\HasTimestamps';

    function let(): void
    {
        $this->beConstructedWith(self::FULLY_QUALIFIED_NAME);
    }

    function it_is_a_structure(): void
    {
        $this->shouldImplement(Structure::class);
    }

    function it_has_a_fully_qualified_name(): void
    {
        $this->getFullyQualifiedName()->fullyQualifiedName->shouldBe(self::FULLY_QUALIFIED_NAME);
        $this->getNamespace()->shouldBe('Vendor\Project');
        $this->getName()->shouldBe('HasTimestamps');
    }

    function it_can_have_phpdoc(): void
    {
        $phpdoc = new StructurePhpdoc();

        $this->structurePhpdoc->shouldBe(null);
        $this->setPhpdoc($phpdoc);
        $this->structurePhpdoc->shouldBe($phpdoc);
    }

    function it_can_have_attributes(): void
    {
        $attribute = new Attribute('Deprecated');

        $this->attributes->shouldBe([]);
        $this->addAttribute($attribute);
        $this->attributes->shouldBe([$attribute]);
        $this->removeAttributes();
        $this->attributes->shouldBe([]);
    }

    function it_can_use_mixins(): void
    {
        $mixin = new Mixin('Vendor\Project\HasName');

        $this->mixins->shouldBe([]);
        $this->addMixin($mixin);
        $this->mixins->shouldBe([$mixin]);
    }

    function it_can_have_constants(): void
    {
        $constant = new Constant('FORMAT', "'c'");

        $this->constants->shouldBe([]);
        $this->addConstant($constant);
        $this->constants->shouldBe([$constant]);
    }

    function it_can_have_properties(): void
    {
        $property = new Property('createdAt');

        $this->properties->shouldBe([]);
        $this->addProperty($property);
        $this->properties->shouldBe([$property]);
    }

    function it_can_have_methods(): void
    {
        $method = new Method('getCreatedAt');

        $this->methods->shouldBe([]);
        $this->addMethod($method);
        $this->methods->shouldBe([$method]);
    }
}
