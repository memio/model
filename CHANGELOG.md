# CHANGELOG

## 4.4.0: PHP 8.4 requirement, property hooks, set visibility and final properties

Dropped support for PHP <8.4

* added `Hook`, and `addHook()` to `Property`
* added `addProperty()` to `Contract`, for properties with hooks
* added set visibility to `Property` and `Argument`, e.g. `makePrivateSet()`
* added `makeFinal()` and `removeFinal()` to `Property`
* upgraded dev tooling to PHP 8.4 rules

## 4.3.0: PHP 8.3 requirement, traits

Dropped support for PHP <8.3

* added `Mixin`, which describes a trait
* added `addMixin()` to `Objekt` and `Enum`
* upgraded dev tooling to PHP 8.3 rules

## 4.2.0: PHP 8.2 requirement, readonly classes and typed constants

Dropped support for PHP <8.2

* added `readonly` support to `Objekt` (PHP 8.2)
* added type support to `Constant` (PHP 8.3)
* added unions of intersection types in `Type`, e.g. `(Countable&Iterator)|null` (PHP 8.2)
* added `true` to the non object types in `Type`
* `null` now has a type hint (PHP 8.2)
* upgraded phpspec to v8

## 4.1.0: PHP 8.1 requirement, enums, readonly and intersection types

Dropped support for PHP <8.1

* added `Enum` and `EnumCase` models (PHP 8.1 enums)
* added `readonly` support to `Property` and `Argument`
* added `Argument::isPromoted()`
* added visibility and `final` support to `Constant`
* added intersection type support in `Type` (e.g. `Countable&Iterator`)
* added `never` to the non object types in `Type`
* allowed phpspec 8

## 4.0.0: PHP 8.0 requirement, attributes, union types and constructor promotion

Dropped support for PHP <8.0

* added `Attribute` model (PHP 8.0 attributes)
* added attributes support to `Objekt`, `Contract`, `Method`, `Property`, `Argument` and `Constant`
* added union type support in `Type` (e.g. `string|int`, `DateTime|null`)
* added `mixed` type hint support in `Type`
* added support for class property types
* added constructor property promotion support (visibility on `Argument`)
* added support for nullable typehints
* added `File::$isStrict` (`true` by default), with `makeStrict()` and `removeStrict()`
* added `iterable`, `object`, `false`, `void`, `self`, `static` and `parent` to the non object types in `Type`
* upgraded dev tooling (PHP CS Fixer 3, PHPStan 2, Rector 2)

## 3.0.2: Dockerised dev environment

* setup Github Actions
* changed tooling from scripts to Makefile
* installed phpstan as a dev dependency
* installed swiss-knife as a dev dependency
* installed rector as a dev dependency
* upgraded PHP CS fixer to v2.19.3
* dockerized for local development

## 3.0.1: PHP 8 and phpspec 7 support

* added PHP 8 support
* added phpspec 7 support

## 3.0.0: PHP 7.2 requirement

Dropped support for PHP <7.2

Other upgrades:

* upgraded PHP CS Fixer (from 2.10 to 2.16)
* upgraded phpspec (from 4.3 to 6.1)

*BC Breaks* - removed deprecated api:

* removed all `make` static constructors

## 2.0.4: Normalized float to double

Normalization from float to double, thanks to @ItsKelsBoys

## 2.0.3: Updated test suite

* upgraded PHP CS Fixer (from 1.6 to 2.10)
* upgraded phpspec (from 3.0 to 4.3)

## 2.0.1: PHP 7.2 support

Added support for PHP 7.2, thanks to @roukmoute

BC break: Object has been renamed to Objekt, has it is a reserved keyword.

## 2.0.0: PHP 7 and Return type hints

This release is the same as 2.0.0-alpha3,
compared to 1.4.1 it brings the following features:

Dropped support for PHP < 7
    
This means we now can use:
    
* scalar type hints
* return type hints
* callable type hint, without having to check PHP version
    
All `make` static constructor were created for PHP < 5.6, they're
now deprecated. Here's an example of what to use instead:
    
```
(new Method('sayHello'))
    ->addArgument(new Argument('string', 'name')))
;
```

## 2.0.0-alpha3: Return type hints

* added return type hints

## 2.0.0-alpha2: Fixes

* fixed PHPdoc return type hints

## 2.0.0-alpha1: PHP 7

Dropped support for PHP < 7
    
This means we now can use:
    
* scalar type hints
* return type hints
* callable type hint, without having to check PHP version
    
All `make` static constructor were created for PHP < 5.6, they're
now deprecated. Here's an example of what to use instead:
    
```
(new Method('sayHello'))
    ->addArgument(new Argument('string', 'name')))
;
```

## 1.4.1: Cancelled FQCN

* reverted the FQCN change

## 1.4.0: Improved FQCN

* improve `FullyQualifiedName` according to PHP Name resolution rules
* added support for PHP 7

## 1.3.5: Improved PHPdoc

* used `@return self`
* used `Objekt[]` when dealing with collections of objects

## 1.3.4: Fixed PHPdoc

* fixed PHPdoc

## 1.3.3: Fixed dependencies

* removed SpecGen to fix dependency cycles
* fixed CS

## 1.3.2: ParameterTag::make()

* fixed `ParameterTag#make`

## 1.3.1: SpecGen

* replaced phpspec extension with SpecGen

## 1.3.0: Argument type FQCN

* changed Argument.type to  be a Fully Qualified Class Name

## 1.2.0: @return and @throws PHPdoc tags

* added `return` PHPdoc tag
* added `throws` PHPdoc tag

## 1.1.0: Type name normalization

* integer, boolean and NULL will be normalized to int, bool and null

## 1.0.1: Small doc fixes

* fixed typos in documentation

## 1.0.0: Import

* imported models from [memio/memio](http://github.com/memio/memio) v1.0.0-rc7
