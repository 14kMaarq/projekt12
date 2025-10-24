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
    public function page4(){
        echo view('main_page4');

    }
    public function page5(){
        echo view('main_page5');

    }
    public function page6(){
        echo view('main_page6');

    }
    public function page7(){
        echo view('main_page7');

    }
    public function page8(){
        echo view('main_page8');

    }
}
