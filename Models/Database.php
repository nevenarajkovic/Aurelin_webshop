<?php


    class Database
    {
        protected $mysql;
        
        public function __construct()
        {
            $this-> mysql = mysqli_connect("localhost", "root", "", "aurelin"); 
        } 
    }