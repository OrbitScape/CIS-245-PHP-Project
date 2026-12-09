<?php
// Primary Author: Zack Voth

abstract class Account extends Connection
{
    private $role;
    // does this need more variables?

    public function __construct()
    {
        throw new \Exception('Not implemented');
    }

    // functions that are for users and admin to implement
    public function publishIncident() {}
    public function deleteIncident() {}
}
