<?php

class Router {

    public function handleRequest(array $get){
        $user_c = new UserController();

        if(!empty($get)){
            if($get['route']==='show_user'){
                $user_c->show();
            }

            else if($get['route']==='create_user'){
                $user_c->create();
            }

            else if($get['route']==='check_create_user'){
                $user_c->checkCreate();
            }

            else if($get['route']==='update_user'){
                $user_c->update();
            }

            else if($get['route']==='check_update_user'){
                $user_c->checkUpdate();
            }

            else if($get['route']==='delete_user'){
                $user_c->delete();
            }
        }

        else {
            $user_c->list();
        }
    }
}
