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

use Memio\Model\Phpdoc\PropertyPhpdoc;

/**
 * @api
 */
class Property
{
    public array $attributes = [];
    public ?Type $type = null;
    public ?PropertyPhpdoc $propertyPhpdoc = null;
    public bool $isStatic = false;
    public bool $isReadonly = false;
    public bool $isFinal = false;
    public string $visibility = 'private';
    public string $setVisibility = '';
    public ?string $defaultValue = null;
    /** @var Hook[] */
    public array $hooks = [];

    /**
     * @api
     */
    public function __construct(public string $name)
    {
    }

    /**
     * @api
     */
    public function addAttribute(Attribute $attribute): self
    {
        $this->attributes[] = $attribute;

        return $this;
    }

    /**
     * @api
     */
    public function removeAttributes(): void
    {
        $this->attributes = [];
    }

    /**
     * @api
     */
    public function setPhpdoc(PropertyPhpdoc $propertyPhpdoc): self
    {
        $this->propertyPhpdoc = $propertyPhpdoc;

        return $this;
    }

    /**
     * @api
     */
    public function makeStatic(): self
    {
        $this->isStatic = true;

        return $this;
    }

    /**
     * @api
     */
    public function removeStatic(): void
    {
        $this->isStatic = false;
    }

    /**
     * @api
     */
    public function makePrivate(): self
    {
        $this->visibility = 'private';

        return $this;
    }

    /**
     * @api
     */
    public function makeProtected(): self
    {
        $this->visibility = 'protected';

        return $this;
    }

    /**
     * @api
     */
    public function makePublic(): self
    {
        $this->visibility = 'public';

        return $this;
    }

    /**
     * @api
     */
    public function setType(string $type): self
    {
        $this->type = new Type($type);

        return $this;
    }

    /**
     * @api
     */
    public function removeType(): void
    {
        $this->type = null;
    }

    /**
     * @api
     */
    public function setDefaultValue(string $defaultValue): self
    {
        $this->defaultValue = $defaultValue;

        return $this;
    }

    /**
     * @api
     */
    public function makeReadonly(): self
    {
        $this->isReadonly = true;

        return $this;
    }

    /**
     * @api
     */
    public function removeReadonly(): self
    {
        $this->isReadonly = false;

        return $this;
    }

    /**
     * @api
     */
    public function makePublicSet(): self
    {
        $this->setVisibility = 'public';

        return $this;
    }

    /**
     * @api
     */
    public function makeProtectedSet(): self
    {
        $this->setVisibility = 'protected';

        return $this;
    }

    /**
     * @api
     */
    public function makePrivateSet(): self
    {
        $this->setVisibility = 'private';

        return $this;
    }

    /**
     * @api
     */
    public function removeSetVisibility(): self
    {
        $this->setVisibility = '';

        return $this;
    }

    /**
     * @api
     */
    public function makeFinal(): self
    {
        $this->isFinal = true;

        return $this;
    }

    /**
     * @api
     */
    public function removeFinal(): self
    {
        $this->isFinal = false;

        return $this;
    }

    /**
     * @api
     */
    public function addHook(Hook $hook): self
    {
        $this->hooks[] = $hook;

        return $this;
    }
}
