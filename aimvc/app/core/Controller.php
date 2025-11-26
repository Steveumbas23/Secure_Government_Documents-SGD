<?php
    class Controller {
        public function __construct(){
            // Base controller can be extended for shared logic.
        }

        // Display method for home
        public function display($view, $data=[]){
            require_once "../app/view/" .$view. ".php";
        }
    }
?>
