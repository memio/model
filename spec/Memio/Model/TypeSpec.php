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

class TypeSpec extends ObjectBehavior
{
    function it_can_be_an_object(): void
    {
        $this->beConstructedWith('Vendor\Project\MyClass');

        $this->getName()->shouldBe('Vendor\Project\MyClass');
        $this->isObject()->shouldBe(true);
        $this->isNullable()->shouldBe(false);
    }

    function it_can_have_a_type_hint_if_it_is_an_object(): void
    {
        $this->beConstructedWith('DateTime');

        $this->hasTypeHint()->shouldBe(true);
    }

    function it_can_have_a_type_hint_if_it_is_an_array(): void
    {
        $this->beConstructedWith('array');

        $this->hasTypeHint()->shouldBe(true);
    }

    function it_can_have_a_type_hint_if_it_is_a_callable(): void
    {
        $this->beConstructedWith('callable');

        $this->hasTypeHint()->shouldBe(true);
    }

    function it_can_have_a_type_hint_if_it_is_a_string(): void
    {
        $this->beConstructedWith('string');

        $this->hasTypeHint()->shouldBe(true);
    }

    function it_can_have_a_type_hint_if_it_is_an_integer(): void
    {
        $this->beConstructedWith('int');

        $this->hasTypeHint()->shouldBe(true);
    }

    function it_can_have_a_type_hint_if_it_is_a_float(): void
    {
        $this->beconstructedwith('float');

        $this->hastypehint()->shouldbe(true);
    }

    function it_can_have_a_type_hint_if_it_is_a_boolean(): void
    {
        $this->beConstructedWith('bool');

        $this->hasTypeHint()->shouldBe(true);
    }

    function it_can_be_an_array(): void
    {
        $this->beConstructedWith('array');

        $this->getName()->shouldBe('array');
        $this->isObject()->shouldBe(false);
    }

    function it_can_be_a_callable(): void
    {
        $this->beConstructedWith('callable');

        $this->getName()->shouldBe('callable');
        $this->isObject()->shouldBe(false);
    }

    function it_can_be_a_string(): void
    {
        $this->beConstructedWith('string');

        $this->getName()->shouldBe('string');
        $this->isObject()->shouldBe(false);
    }

    function it_can_be_a_boolean(): void
    {
        $this->beConstructedWith('bool');

        $this->getName()->shouldBe('bool');
        $this->isObject()->shouldBe(false);
    }

    function it_normalizes_boolean_name(): void
    {
        $this->beConstructedWith('boolean');

        $this->getName()->shouldBe('bool');
        $this->isObject()->shouldBe(false);
    }

    function it_can_be_a_resource(): void
    {
        $this->beConstructedWith('resource');

        $this->getName()->shouldBe('resource');
        $this->isObject()->shouldBe(false);
    }

    function it_can_be_an_integer(): void
    {
        $this->beConstructedWith('int');

        $this->getName()->shouldBe('int');
        $this->isObject()->shouldBe(false);
    }

    function it_normalizes_integer_name(): void
    {
        $this->beConstructedWith('integer');

        $this->getName()->shouldBe('int');
        $this->isObject()->shouldBe(false);
    }

    function it_can_be_a_float(): void
    {
        $this->beConstructedWith('float');

        $this->getName()->shouldBe('float');
        $this->isObject()->shouldBe(false);
    }

    function it_normalizes_float_name(): void
    {
        $this->beConstructedWith('double');

        $this->getName()->shouldBe('float');
        $this->isObject()->shouldBe(false);
    }

    function it_can_be_null(): void
    {
        $this->beConstructedWith('null');

        $this->getName()->shouldBe('null');
        $this->isObject()->shouldBe(false);
    }

    function it_normalizes_null_name(): void
    {
        $this->beConstructedWith('NULL');

        $this->getName()->shouldBe('null');
        $this->isObject()->shouldBe(false);
    }

    function it_can_be_unknown(): void
    {
        $this->beConstructedWith('mixed');

        $this->getName()->shouldBe('mixed');
        $this->isObject()->shouldBe(false);
        $this->hasTypeHint()->shouldBe(true);
    }

    function it_can_be_a_nullable_object(): void
    {
        $this->beConstructedWith('?DateTime');

        $this->getName()->shouldBe('DateTime');
        $this->isObject()->shouldBe(true);
        $this->hasTypeHint()->shouldBe(true);
        $this->isNullable()->shouldBe(true);
    }

    function it_can_be_a_nullable_scalar(): void
    {
        $this->beConstructedWith('?string');

        $this->getName()->shouldBe('string');
        $this->isObject()->shouldBe(false);
        $this->hasTypeHint()->shouldBe(true);
        $this->isNullable()->shouldBe(true);
    }

    function it_can_be_a_nullable_array(): void
    {
        $this->beConstructedWith('?array');

        $this->getName()->shouldBe('array');
        $this->isObject()->shouldBe(false);
        $this->hasTypeHint()->shouldBe(true);
        $this->isNullable()->shouldBe(true);
    }

    function it_normalizes_nullable_names(): void
    {
        $this->beConstructedWith('?boolean');

        $this->getName()->shouldBe('bool');
        $this->isObject()->shouldBe(false);
        $this->isNullable()->shouldBe(true);
    }

    function it_can_be_a_union_type(): void
    {
        $this->beConstructedWith('string|int');

        $this->getName()->shouldBe('string|int');
        $this->isUnionType->shouldBe(true);
        $this->hasTypeHint()->shouldBe(true);
        $this->types->shouldHaveCount(2);
    }

    function it_can_be_a_nullable_union_type(): void
    {
        $this->beConstructedWith('string|null');

        $this->getName()->shouldBe('string|null');
        $this->isUnionType->shouldBe(true);
        $this->isNullable()->shouldBe(true);
    }

    function it_normalizes_union_type_names(): void
    {
        $this->beConstructedWith('boolean|integer');

        $this->getName()->shouldBe('bool|int');
        $this->isUnionType->shouldBe(true);
    }

    function it_can_be_a_union_type_with_object(): void
    {
        $this->beConstructedWith('DateTime|string');

        $this->getName()->shouldBe('DateTime|string');
        $this->isUnionType->shouldBe(true);
        $this->types[0]->isObject->shouldBe(true);
    }

    function it_does_not_mistake_iterable_for_an_object(): void
    {
        $this->beConstructedWith('iterable');

        $this->getName()->shouldBe('iterable');
        $this->isObject()->shouldBe(false);
        $this->hasTypeHint()->shouldBe(true);
    }

    function it_does_not_mistake_object_for_an_object(): void
    {
        $this->beConstructedWith('object');

        $this->getName()->shouldBe('object');
        $this->isObject()->shouldBe(false);
        $this->hasTypeHint()->shouldBe(true);
    }

    function it_does_not_mistake_false_for_an_object(): void
    {
        $this->beConstructedWith('false');

        $this->getName()->shouldBe('false');
        $this->isObject()->shouldBe(false);
        $this->hasTypeHint()->shouldBe(true);
    }

    function it_does_not_mistake_void_for_an_object(): void
    {
        $this->beConstructedWith('void');

        $this->getName()->shouldBe('void');
        $this->isObject()->shouldBe(false);
        $this->hasTypeHint()->shouldBe(true);
    }

    function it_does_not_mistake_self_for_an_object(): void
    {
        $this->beConstructedWith('self');

        $this->getName()->shouldBe('self');
        $this->isObject()->shouldBe(false);
        $this->hasTypeHint()->shouldBe(true);
    }

    function it_does_not_mistake_static_for_an_object(): void
    {
        $this->beConstructedWith('static');

        $this->getName()->shouldBe('static');
        $this->isObject()->shouldBe(false);
        $this->hasTypeHint()->shouldBe(true);
    }

    function it_does_not_mistake_parent_for_an_object(): void
    {
        $this->beConstructedWith('parent');

        $this->getName()->shouldBe('parent');
        $this->isObject()->shouldBe(false);
        $this->hasTypeHint()->shouldBe(true);
    }

    function it_can_be_never(): void
    {
        $this->beConstructedWith('never');

        $this->getName()->shouldBe('never');
        $this->isObject()->shouldBe(false);
        $this->hasTypeHint()->shouldBe(true);
    }

    function it_can_be_an_intersection_type(): void
    {
        $this->beConstructedWith('Countable&Vendor\Project\MyInterface');

        $this->getName()->shouldBe('Countable&Vendor\Project\MyInterface');
        $this->isIntersectionType->shouldBe(true);
        $this->isUnionType->shouldBe(false);
        $this->isObject()->shouldBe(false);
        $this->hasTypeHint()->shouldBe(true);
        $this->isNullable()->shouldBe(false);
        $this->types->shouldHaveCount(2);
        $this->types[0]->getName()->shouldBe('Countable');
        $this->types[1]->getName()->shouldBe('Vendor\Project\MyInterface');
    }

    function it_can_be_a_union_of_intersection_types(): void
    {
        $this->beConstructedWith('(Countable&Vendor\Project\MyInterface)|integer|null');

        $this->getName()->shouldBe('(Countable&Vendor\Project\MyInterface)|int|null');
        $this->isUnionType->shouldBe(true);
        $this->isIntersectionType->shouldBe(false);
        $this->isObject()->shouldBe(false);
        $this->isNullable()->shouldBe(true);
        $this->types->shouldHaveCount(3);
        $this->types[0]->getName()->shouldBe('Countable&Vendor\Project\MyInterface');
        $this->types[0]->isIntersectionType->shouldBe(true);
        $this->types[0]->types->shouldHaveCount(2);
        $this->types[1]->getName()->shouldBe('int');
    }

    function it_can_be_true(): void
    {
        $this->beConstructedWith('true');

        $this->getName()->shouldBe('true');
        $this->isObject()->shouldBe(false);
        $this->hasTypeHint()->shouldBe(true);
    }

    function it_can_have_a_type_hint_if_it_is_null(): void
    {
        $this->beConstructedWith('null');

        $this->hasTypeHint()->shouldBe(true);
    }
}
