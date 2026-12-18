<?php

use Spatie\ErrorSolutions\SolutionProviders\BadMethodCallSolutionProvider;
use Spatie\ErrorSolutions\Tests\TestClasses\Models\Oauth2Client;

it('can recommend a method when the class name contains a digit', function () {
    $solution = (new BadMethodCallSolutionProvider)->getSolutions(getUndefinedMethodException('getNme'))[0];

    expect($solution->getSolutionDescription())->toEqual('Did you mean '.Oauth2Client::class.'::getName() ?');
});

it('can recommend a method when the method name contains an underscore', function () {
    $solution = (new BadMethodCallSolutionProvider)->getSolutions(getUndefinedMethodException('get_secrt'))[0];

    expect($solution->getSolutionDescription())->toEqual('Did you mean '.Oauth2Client::class.'::get_secret() ?');
});

it('can recommend methods with PHP identifier characters', function (string $method, string $suggestion) {
    $solution = (new BadMethodCallSolutionProvider)->getSolutions(getUndefinedMethodException($method))[0];

    expect($solution->getSolutionDescription())->toEqual('Did you mean '.Oauth2Client::class."::{$suggestion}() ?");
})->with([
    ['_get2_secrt', '_get2_secret'],
    ['get_cafè', 'get_café'],
]);

it('does not solve malformed method references', function (string $reference) {
    $exception = new BadMethodCallException("Call to undefined method {$reference}()");

    expect((new BadMethodCallSolutionProvider)->canSolve($exception))->toBeFalse();
})->with([
    '123::getName',
    '2Client::getName',
    'App\\2Client::getName',
    'App\\\\Client::getName',
    'App\\::getName',
    'Bad-Client::getName',
    Oauth2Client::class.'::2getName',
    Oauth2Client::class.'::get-Name',
    Oauth2Client::class.'::',
]);

// Helpers
function getUndefinedMethodException(string $method): BadMethodCallException
{
    return new BadMethodCallException('Call to undefined method '.Oauth2Client::class."::{$method}()");
}
