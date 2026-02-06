<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
     public function index()
    {
        $vars['title'] = 'Home';
        return view('page',$vars);
    }
}
