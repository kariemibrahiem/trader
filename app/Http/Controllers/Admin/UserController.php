<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Services\Admin\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(protected UserService $service){}

    public function index(Request $request){
        return $this->service->index($request);
    }

    public function create(){
        return $this->service->create();
    }

    public function store(UserRequest $request){
        return $this->service->store($request);
    }


    public function edit($id){
        return $this->service->edit($id);
    }

    public function update(UserRequest $request, $id){
        return $this->service->update($request, $id);
    }


    public function destroy($id){
        return $this->service->destroy($id);
    }


    public function updateColumnSelected(Request $request)
    {
        return $this->service->updateColumnSelected($request,'status');
    }



    public function destroySelected(Request $request){
        return $this->service->deleteSelected($request);
    }
}
