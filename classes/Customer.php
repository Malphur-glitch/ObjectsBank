<?php
declare(strict_types=1);

require_once __DIR__ . '/Account.php';

class Customer{
    public string $forename;
    public string $surname;
    public string $email;
    public string $password;
    /** @var Account[] */
    public array $accounts = [];

    public function __construct(string $forename, string $surname, string $email, string $password, array $accounts = []){
        $this->forename = $forename;
        $this->surname = $surname;
        $this->email = $email;
        $this->password = $password;
        $this->accounts = $accounts;
    }

    public function addAccount(Account $account): void{
        $this->accounts[] = $account;
    }

    public function getFullName(): string{
        return $this->forename . ' ' . $this->surname;
    }

}


