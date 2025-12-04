<?php

class UserController extends AbstractController
{
    public function show() : void
    {
        $this->render("show", []);
    }

    public function create() : void
    {
        $this->render("create", []);
    }

    public function checkCreate() : void {
        $email = $_POST['email'];
        $firstName = $_POST['first_name'];
        $lastName = $_POST['last_name'];

        $u = new User($email, $firstName, $lastName);

        $User_m = new UserManager();
        $User_m->create($u);

        header("Location: .");
    }

    public function update() : void
    {
        $this->render("update", []);
    }

    public function checkUpdate() : void {
        $email = $_POST['email'];
        $firstName = $_POST['first_name'];
        $lastName = $_POST['last_name'];

        $u = new User($email, $firstName, $lastName, $_POST['id']);

        $User_m = new UserManager();
        $User_m->update($u);

        header("Location: .");
    }

    public function delete() : void
    {
        $id = $_GET['id'];
        $um = new UserManager();
        $um->delete($um->findOne($id));

        header("Location: .");
    }

    public function list() : void 
    {
        $this->render("list", []);
    }
}