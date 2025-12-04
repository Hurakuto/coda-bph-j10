<?php

class User{


    public function __construct(private string $email, private string $first_name, private string $last_name, private ? int $id = null){}

    public function getId(){
        return $this->id;
    }

    public function setId($id){
        $this->id = $id;
    }

    public function getfirstName(){
        return $this->first_name;
    }

    public function setfirstName($firstName){
        $this->first_name = $firstName;
    }

    public function getlastName(){
        return $this->last_name;
    }

    public function setlastName($lastName){
        $this->last_name = $lastName;
    }

    public function getEmail(){
        return $this->email;
    }

    public function setEmail($email){
        $this->email = $email;
    }
}