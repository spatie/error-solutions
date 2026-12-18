<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Spatie\ErrorSolutions\SolutionProviders\Laravel\InvalidRouteActionSolutionProvider;
use Spatie\ErrorSolutions\Support\Laravel\Composer\ComposerClassMap;
use Spatie\ErrorSolutions\Tests\stubs\Laravel\Controllers\TestTypoController;

beforeEach(function () {
    app()->bind(
        ComposerClassMap::class,
        function () {
            return new ComposerClassMap(__DIR__.'/../../../vendor/autoload.php');
        }
    );
});

it('can solve the exception', function () {
    $canSolve = app(InvalidRouteActionSolutionProvider::class)->canSolve(getInvalidRouteActionException());

    expect($canSolve)->toBeTrue();
});

it('can recommend changing the routes method', function () {
    Route::get('/test', TestTypoController::class);

    $solution = app(InvalidRouteActionSolutionProvider::class)->getSolutions(getInvalidRouteActionException())[0];

    expect(Str::contains($solution->getSolutionDescription(), 'Did you mean `TestTypoController`'))->toBeTrue();
});

it('wont recommend another controller class if the names are too different', function () {
    Route::get('/test', TestTypoController::class);

    $invalidController = 'UnrelatedTestTypoController';

    $solution = app(InvalidRouteActionSolutionProvider::class)->getSolutions(getInvalidRouteActionException($invalidController))[0];

    expect(Str::contains($solution->getSolutionDescription(), 'Did you mean `TestTypoController`'))->toBeFalse();
});

it('can solve the exception when the controller name contains a digit', function () {
    $exception = getInvalidRouteActionException('App\Http\Controllers\Api\V2\UserController');

    $provider = app(InvalidRouteActionSolutionProvider::class);

    expect($provider->canSolve($exception))->toBeTrue()
        ->and($provider->getSolutions($exception)[0]->getSolutionTitle())->toEqual('`App\Http\Controllers\Api\V2\UserController` was not found.');
});

it('can solve the exception with PHP identifier characters', function (string $controller) {
    $exception = getInvalidRouteActionException($controller);

    $provider = app(InvalidRouteActionSolutionProvider::class);

    expect($provider->canSolve($exception))->toBeTrue()
        ->and($provider->getSolutions($exception)[0]->getSolutionTitle())->toEqual("`{$controller}` was not found.");
})->with([
    '\\App\\_Api2\\_User_Controller',
    'Équipe\\Contrôleur2',
    "App\\Controller\x80\xff",
]);

it('does not solve malformed controller references', function (string $controller) {
    $provider = app(InvalidRouteActionSolutionProvider::class);

    expect($provider->canSolve(getInvalidRouteActionException($controller)))->toBeFalse();
})->with([
    '123',
    '2Controller',
    'App\\2Controller',
    'App\\\\Controller',
    'App\\',
    '\\\\App\\Controller',
    'Bad-Controller',
    'Controller::method',
    '',
]);

// Helpers
function getInvalidRouteActionException(string $controller = 'TestTypooController'): UnexpectedValueException
{
    return new UnexpectedValueException("Invalid route action: [{$controller}]");
}
