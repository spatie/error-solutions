<?php

namespace Spatie\ErrorSolutions\Tests\TestClasses\Models;

class Oauth2Client
{
    public $client_name;

    public $_client2_name;

    public $café_name;

    public function getName()
    {
        return $this->client_name;
    }

    public function get_secret()
    {
        return '';
    }

    public function _get2_secret()
    {
        return '';
    }

    public function get_café()
    {
        return '';
    }
}
