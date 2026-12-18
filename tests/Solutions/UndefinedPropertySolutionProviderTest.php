<?php

use Spatie\ErrorSolutions\SolutionProviders\UndefinedPropertySolutionProvider;
use Spatie\ErrorSolutions\Tests\TestClasses\Models\Oauth2Client;

it('can solve an undefined property exception when there is a similar property', function () {
    $providerClass = UndefinedPropertySolutionProvider::class;

    $canSolve = (new $providerClass)->canSolve(getUndefinedPropertyException());

    expect($canSolve)->toBeTrue();
});

it('cannot solve an undefined property exception when there is no similar property', function () {
    $providerClass = UndefinedPropertySolutionProvider::class;

    $canSolve = (new $providerClass)->canSolve(getUndefinedPropertyException('balance'));

    expect($canSolve)->toBeFalse();
});

it('can recommend a property name when there is a similar property', function () {
    $providerClass = UndefinedPropertySolutionProvider::class;

    $solution = (new $providerClass)->getSolutions(getUndefinedPropertyException())[0];

    expect($solution->getSolutionDescription())->toEqual('Did you mean Spatie\ErrorSolutions\Tests\TestClasses\Models\Car::$color ?');
});

it('cannot recommend a property name when there is no similar property', function () {
    $providerClass = UndefinedPropertySolutionProvider::class;

    $solution = (new $providerClass)->getSolutions(getUndefinedPropertyException('balance'))[0];

    expect($solution->getSolutionDescription())->toEqual('');
});

it('can recommend a property when the names contain digits and underscores', function () {
    $exception = new ErrorException('Undefined property: Spatie\ErrorSolutions\Tests\TestClasses\Models\Oauth2Client::$client_nme');

    $solution = (new UndefinedPropertySolutionProvider)->getSolutions($exception)[0];

    expect($solution->getSolutionDescription())->toEqual('Did you mean Spatie\ErrorSolutions\Tests\TestClasses\Models\Oauth2Client::$client_name ?');
});

it('can recommend properties with PHP identifier characters', function (string $property, string $suggestion) {
    $class = Oauth2Client::class;
    $exception = new ErrorException("Undefined property: {$class}::\${$property}");

    $solution = (new UndefinedPropertySolutionProvider)->getSolutions($exception)[0];

    expect($solution->getSolutionDescription())->toEqual("Did you mean {$class}::\${$suggestion} ?");
})->with([
    ['_client2_nme', '_client2_name'],
    ['café_nme', 'café_name'],
]);

it('does not solve malformed property references', function (string $reference) {
    $exception = new ErrorException("Undefined property: {$reference}");

    expect((new UndefinedPropertySolutionProvider)->canSolve($exception))->toBeFalse();
})->with([
    '123::$color',
    '2Client::$color',
    'App\\2Client::$color',
    'App\\\\Client::$color',
    'App\\::$color',
    'Bad-Client::$color',
    Oauth2Client::class.'::$2client_name',
    Oauth2Client::class.'::$client_name-invalid',
    Oauth2Client::class.'::$',
]);

// Helpers
function getUndefinedPropertyException(string $property = 'colro'): ErrorException
{
    return new ErrorException("Undefined property: Spatie\ErrorSolutions\Tests\TestClasses\Models\Car::$$property ");
}
