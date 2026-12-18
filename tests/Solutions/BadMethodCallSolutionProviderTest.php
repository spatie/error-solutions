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

// Helpers
function getUndefinedMethodException(string $method): BadMethodCallException
{
    return new BadMethodCallException('Call to undefined method '.Oauth2Client::class."::{$method}()");
}
