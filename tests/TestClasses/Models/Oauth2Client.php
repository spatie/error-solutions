<?php

namespace Spatie\ErrorSolutions\Tests\TestClasses\Models;

class Oauth2Client
{
    public $client_name;

    public function getName()
    {
        return $this->client_name;
    }

    public function get_secret()
    {
        return '';
    }
}
