<?php 

class ABC {
    private $name = "shahnavaz";
    private $arr = ['shahnavaz' => 'shahnavaz', 'test'=>'test'];
    function __get($var){
         echo $this->name;
         echo '<br>';
         echo 'mathod call while undefined or private variable access';
    }

}

?>