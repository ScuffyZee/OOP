<?php

class Bankacc{
    private $id;
    private $balance;
    
    public function setId($id) {
        $this->id = $id;

    }

    public function getId(){
        return $this->id;

    }   

    public function setBal($balance) {
        $this->balance = $balance;

    }

    public function getBal() {
        return $this->balance;
    }
}

$user = new Bankacc();
$user->setId("10002353283");
echo $user->getId();
echo "<br>";
$user->setBal("100000");
echo $user->getBal();

?>