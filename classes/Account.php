<?php
declare(strict_types = 1);

class Account{

    public function __construct(
        public int $number, 
        public string $type, 
        protected float $balance){
   
    }

    public function deposit(float $amount): float{
        if ($amount <= 0) {
            throw new InvalidArgumentException("Deposit amount must be positive.");
        }
        $this->balance += $amount;
        return $this->balance;
    }

    public function withdraw(float $amount): float{
        if ($amount <= 0) {
            throw new InvalidArgumentException("Withdrawal amount must be positive.");
        }
        if ($amount > $this->balance) {
            throw new RuntimeException("Insufficient funds for withdrawal.");
        }
        $this->balance -= $amount;
        return $this->balance;
    }

    public function getBalance(): float{
        return $this-> balance;
    }

}

?>





