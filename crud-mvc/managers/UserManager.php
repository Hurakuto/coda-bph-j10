<?php

class UserManager extends AbstractManager{

    public function __construct(){
        parent::__construct();
    }

    public function create(User $user) : User {
        $query = $this->db->prepare("INSERT INTO users (email, first_name, last_name) VALUES(:email, :first_name, :last_name)");
        $parameters = [
            "first_name" => $user->getfirstName(),
            "last_name" => $user->getlastName(),
            "email" => $user->getEmail()
        ];

        $query->execute($parameters);

        $user = new User($user->getEmail(), $user->getfirstName(), $user->getlastName());

        return $user;
    }

    public function update(User $user) : User {
        $query = $this->db->prepare("UPDATE users SET first_name=:firstName, last_name=:lastName, email=:email WHERE id=:id");
        $parameters = [
            "id" => $user->getId(),
            "firstName" => $user->getfirstName(),
            "lastName" => $user->getlastName(),
            "email" => $user->getEmail(),
        ];

        $query->execute($parameters);

        $user = new User($user->getEmail(), $user->getfirstName(), $user->getlastName());

        return $user;

    }

    public function delete(User $user) : void {
        $query = $this->db->prepare("DELETE FROM users WHERE id=:id");
        $parameters = [
            "id" => $user->getId()
        ];

        $query->execute($parameters);
    }

    public function findOne(int $id) : User {
        $query = $this->db->prepare("SELECT * FROM users WHERE id=:id");
        $parameters = [
            "id" => $id
        ];

        $query->execute($parameters);
        $result = $query->fetch(PDO::FETCH_ASSOC);
        
        $user = new User($result['email'], $result['first_name'], $result['last_name'], $result['id']);

        return $user;
    }

    public function findAll() : array {
        $query = $this->db->prepare("SELECT * FROM users");
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_ASSOC);

        return $results;
    }
}