<?php
    class App{
        public $controller = "";
        public $method = "";
        public $parameter = [];

        public function __construct(){
            $defaultController = isset($_SESSION['user']) ? "Home" : "Auth";
            $defaultMethod = isset($_SESSION['user']) ? "index" : "signin";
            $this->initDefaultController($defaultController, $defaultMethod, "");

            $url = $this->parseURL();
            //var_dump($url); // cek hasil awal

            // ✅ Cek file controller
            if (isset($url[0]) && file_exists('../app/controller/' . $url[0] . '.php')) {
                $this->controller = $url[0];
                unset($url[0]); // buang controller
            }

            require_once '../app/controller/' . $this->controller . '.php';
            $this->controller = new $this->controller;

            // ✅ Cek method
            if (isset($url[1])) {
                $name_method = $url[1];
                if(!$this->starts_with($name_method, "_")) {
                    if(method_exists($this->controller, $name_method)) {
                        $this->method = $name_method;
                        unset($url[1]);
                    }
                }else {
                    unset($url[1]);
                }
            }

            // ✅ Handle Input Parameters (tanpa reset index array)
            if (!empty($url)) {
                $this->parameter = $url;   // biar index tetap [2], [3], dst
            } else {
                $this->parameter = [];
            }

            // Jalankan controller & method
            call_user_func_array([$this->controller, $this->method], $this->parameter);

            // Debug (cek hasil akhir)
            // var_dump($this->parameter);
        }

        private function starts_with($str, $prefix) {
            return strpos($str, $prefix) === 0;
        }

        private function initDefaultController($controller, $method, $param){
            $this->controller = $controller;
            $this->method = $method;
            $this->parameter = $param;
        }

        public function parseURL(){
            if (isset($_GET['url'])) {
                $url = rtrim($_GET['url'], '/');
                $url = filter_var($url, FILTER_SANITIZE_URL);
                return explode('/', $url);
            }
            return []; // kalau tidak ada url
        }
    }
?>
