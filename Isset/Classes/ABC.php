<?php 

class ABC {
    private $arr = ['name'=>'shahnavaz', 'email'=>'shahnavazpatni@gmail.com', 'isActive'=>true];
    private $var = "shahnavaz";

    public function __isset($name){

       
        if(isset($this->var)){
            return true;
        }else{
            return false;
        }
        if(isset($this->arr[$name])){
            return true;
        }else{
            return false;
        }
    } 
}

?>