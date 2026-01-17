<?php

class Customer
{
    private $first_name;
    private $last_name;
    private $accounts;

    public function __construct($first_name, $last_name, $accounts)
    {
        $this->first_name = $first_name;
        $this->last_name = $last_name;
        $this->accounts = $accounts;
    }

    public function getFullName()
    {
        return $this->first_name . " " . $this->last_name;
    }

    public function getAccounts()
    {
        return $this->accounts;
    }
}
