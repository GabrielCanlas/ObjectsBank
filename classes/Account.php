<?php

class Account
{
    private $account_number;
    private $account_type;
    private $balance;

    public function __construct($account_number, $account_type, $balance)
    {
        $this->account_number = $account_number;
        $this->account_type = $account_type;
        $this->balance = $balance;
    }

    public function getAccountNumber()
    {
        return $this->account_number;
    }

    public function getAccountType()
    {
        return $this->account_type;
    }

    public function getBalance()
    {
        return $this->balance;
    }
}
