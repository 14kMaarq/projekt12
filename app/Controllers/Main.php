<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\RequestInterface;
use Psr\Log\LoggerInterface;

class Main extends BaseController
{
public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger){
    parent::initController($request, $response,$logger);
}

    public function index()
    {
        
        echo view('main_page');
    }
    public function page2(){
        echo view('main_page2');

    }
    public function page3(){
        echo view('main_page3');

    }
}
