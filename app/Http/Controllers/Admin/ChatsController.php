<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\ChatsService as ObjService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatsController extends Controller
{
    public function __construct(protected ObjService $objService ) {}

    public function index(Request $request)
    {
        return $this->objService->index($request);
    }

    public function show($id){
        return $this->objService->show($id);
    }

    
}