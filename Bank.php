<?php
class Bank{
    public $name;
    private $balance;

    function __construct($name, $initialDeposit) {
        $this->name = $name;
        $this->balance = $initialDeposit;
    }

    public function getBalance() {
        return "Your current balance is Php $this->balance";
    }

    public function depositSuccess() {
        return "Your deposit is success!" . $this->getBalance();
    }

    public function depositf() {
        return "Your deposit did not go through." .  $this->getBalance();
    }

    public function deposit($depositAmount) {
        if ($depositAmount > 0) {
            $this->balance += $depositAmount;
            return $this->depositSuccess();
        } else {
            return $this-> depositf();
        }
        
    }

    public function withdraw($withdrawAmmount) {
        if ($this->balance == 0) {
            return "Your current balance is 0";
        } else if ($this->balance < $withdrawAmmount) {
            return "Current  balance is less than amount withdrawn";
        } else if ($withdrawAmmount <= 0) {
            return "Insufficient amount withdrawn.";
        }else {
            $this->balance -= $withdrawAmmount;
            return "Your withdrawal is success!" . $this->getBalance();
        }
    }

}

$user1 = new Bank("lorenzo", 1000);
echo $user1->getBalance();
echo "<br>";
echo $user1->withdraw(1000);

?>