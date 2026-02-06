<?php

namespace App\Controllers;

class Home extends BaseController
{
     public function index()
    {
        $vars['title'] = 'Home';
        return view('page',$vars);
    }
}
