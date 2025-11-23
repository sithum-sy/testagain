<?php
class myClass {
    private $user_name;
    function getUserName(){
        if($this->user_name==""){
            return "Guest";
        }
        return $this->user_name;
    }
}