<?php

namespace Controller;
use Libs\View;

class IndexController
{
    public function home()
    {
        View::render('contato.index');
    }

    public function login(){
        View::render('login.index',[]);
    }
}