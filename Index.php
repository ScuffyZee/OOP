<?php
class User {
  public $name;
  private $id;

  function __construct($name) {
    $this->name = $name;
  }

  public function setId($id) {
    $this->id = $id;
  }

  public function getId() {
    return $this->id;
  }
}

$user1 = new User("Quimps");
$user1->setId("CS25");
echo $user1->getId();
?>
     