<?php

namespace App\Services\Admin;

use App\Models\Admin as ObjModel;
use App\Services\BaseService;
use Flasher\Laravel\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class AdminService extends BaseService
{
    protected string $folder = 'content/admin';
    protected string $route = 'admins';

    public function __construct(ObjModel $objModel)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
            ->editColumn('created_at', function ($obj) {
                    return $obj->created_at ? $obj->created_at->format('Y-m-d') : '';
                })
                ->editColumn('image', function ($obj) {
                    return $this->imageDataTable($obj->image);
                })
                ->addColumn('action', function ($obj) {
                            $user = Auth::guard('admin')->user();
                            $buttons = '';

                                                        if ($user && $user->can($this->route . "_edit")) {
                                $buttons .= '
                                    <a href="' . route($this->route . '.edit', $obj->id) . '" 
                                    class="btn btn-info btn-sm rounded-pill me-1" 
                                    style="opacity:0.7 !important;" 
                                    title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>';
                            }

                            if ($user && $user->can($this->route . "_delete")) {
                                $buttons .= '
                                    <button type="button" 
                                            class="btn btn-danger btn-sm rounded-pill delete-confirm" 
                                            data-url="' . route($this->route . '.destroy', $obj->id) . '" 
                                            style="opacity:0.7;" 
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>';
                            }

                            return $buttons;
                        })
                        ->editColumn("created_at", function ($obj) {
                            return $obj->created_at ? $obj->created_at->format('Y-m-d H:i:s') : '';
                        })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
                'createRoute' => route($this->route . '.create'),
                'bladeName' => "",
                'route' => $this->route,
            ]);
        }
    }

    public function create()
    {
        return view("{$this->folder}/patials/create", [
            'storeRoute' => route("{$this->route}.store"),
        ]);
    }

    public function store($data)
    {
        try {
            $data['code'] = rand(100000, 999999) . Str::random(5); 
            if(isset($data["image"])){
                $data['image'] = $this->handleFile($data['image'], 'admins');
            }
            $this->createData(
                collect($data)->only($this->model->getFillable())->toArray()
            );
            if (request()->ajax()) {
                return response()->json(['status' => 200, 'message' => "تمت العملية بنجاح"]);
            }

            return redirect()->route("{$this->route}.index")->with('success', 'تمت العملية بنجاح');

        } catch (\Exception $e) {

            if (request()->ajax()) {
                return response()->json([
                    'status' => 500,
                    'message' => 'حدث خطأ ما.' . $e->getMessage(),
                    'خطأ' => $e->getMessage()
                ]);
            }

            return redirect()->back()->with('error', 'حدث خطأ ما.' . $e->getMessage());
        }
    }





    public function edit($obj)
    {
        return view("{$this->folder}/patials/edit", [
            'obj' => $obj,
            'updateRoute' => route("{$this->route}.update", $obj->id),
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        try {
            if(isset($data["image"])){
                $data['image'] = $this->handleFile($data['image'], 'admins', $oldObj->image);
            }else{
                $data = Arr::except($data, ['image']);
            }
            if($data['password'] == null){
                $data = Arr::except($data, ['password']);
            } else {
                $data['password'] = bcrypt($data['password']);
            }

            $this->updateData($id, $data);

            if (request()->ajax()) {
                return response()->json(['status' => 200, 'message' => "تمت العملية بنجاح"]);
            }

            return redirect()->route("{$this->route}.index")->with('success', 'تمت العملية بنجاح');

        } catch (\Exception $e) {

            if (request()->ajax()) {
                return response()->json([
                    'status' => 500,
                    'message' => 'حدث خطأ ما.' . $e->getMessage(),
                    'خطأ' => $e->getMessage()
                ]);
            }

            return redirect()->back()->with('error', 'حدث خطأ ما. ' . $e->getMessage());
        }
    }
    public function profile(){
        $admin = Auth::guard('admin')->user();
        return view("{$this->folder}/profile", [
            'admin' => $admin,
            'updateRoute' => route("{$this->route}.update", $admin->id),
        ]);
    }
}