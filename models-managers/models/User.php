<?php

class User{


    public function __construct(private string $firstName, private string $lastName, private string $email, private string $password, private DateTime $created_at, private ? int $id = null){}

    public function getId(){
        return $this->id;
    }

    public function setId($id){
        $this->id = $id;
    }

    public function getfirstName(){
        return $this->firstName;
    }

    public function setfirstName($firstName){
        $this->firstName = $firstName;
    }

    public function getlastName(){
        return $this->lastName;
    }

    public function setlastName($lastName){
        $this->lastName = $lastName;
    }

    public function getEmail(){
        return $this->email;
    }

    public function setEmail($email){
        $this->email = $email;
    }

    public function getPassword(){
        return $this->password;
    }

    public function setPassword($password){
        $this->password = $password;
    }

    public function getCreated_at(){
        return $this->created_at;
    }

    public function setCreated_at($created_at){
        $this->created_at = $created_at;
    }
}