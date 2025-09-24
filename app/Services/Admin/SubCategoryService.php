<?php

namespace App\Services\Admin;

use App\Models\Category;
use App\Models\SubCategory as ObjModel;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class SubCategoryService extends BaseService
{
    protected string $folder = 'content/sub_category';
    protected string $route = 'sub_categorys';

    public function __construct(protected ObjModel $objModel , protected Category $categoryModel)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {            

        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->editColumn("created_at", function ($obj) {
                    return $obj->created_at ? $obj->created_at->format('Y-m-d') : '';
                })
                ->editColumn('image', function ($obj) {
                    return $this->imageDataTable($obj->image);
                })
                ->editColumn("category", function ($obj) {
                    return $obj->category ? $obj->category->getTranslation("name", app()->getLocale()) : '';
                })
                ->editColumn("name", function ($obj) {
                    return $obj->getTranslation("name", app()->getLocale());
                })
                ->editColumn("description", function ($obj) {
                    return $obj->getTranslation("description", app()->getLocale());
                })
                ->addColumn('action', function ($obj) {
                    $user = Auth::guard('admin')->user();
                    $buttons = '';

                    if ($user && $user->can("subcategorys_edit")) {
                        $buttons .= '<a href="' . route($this->route . '.edit', $obj->id) . '" 
                            class="btn btn-info btn-sm rounded-pill me-1" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>';
                    }

                    if ($user && $user->can("subcategorys_delete")) {
                        $buttons .= '<button type="button" class="btn btn-danger btn-sm rounded-pill delete-confirm" 
                            data-url="' . route($this->route . '.destroy', $obj->id) . '" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>';
                    }

                    return $buttons;
                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        }

        return view($this->folder . '/index', [
            'createRoute' => route($this->route . '.create'),
            'bladeName'   => "",
            'route'       => $this->route,
        ]);
    }


    public function create()
    {
        return view("{$this->folder}/partials/create", [
            'storeRoute' => route("{$this->route}.store"),
            "route" => $this->route,
            "categories" => $this->categoryModel->all(),
        ]);
    }

    public function store($data)
    {
        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'SubCategory');
        }


        try {
            $this->createData($data);
            return redirect()->route("{$this->route}.index")->with(['success' => trns('The operation was successful.')]);
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => trns('An error occurred.') . ' ' . $e->getMessage()])->withInput();

        }
    }

    public function edit($obj)
    {
        return view("{$this->folder}/partials/edit", [
            'obj' => $obj,
            "route" => $this->route,
            'updateRoute' => route("{$this->route}.update", (int)$obj->id),
            "categories" => $this->categoryModel->all(),
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'SubCategory');

            if ($oldObj->image) {
                $this->deleteFile($oldObj->image);
            }
        }

        try {
            $oldObj->update($data);
            return redirect()->route("{$this->route}.index")->with(['success' => trns('The operation was successful.')]);

        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => trns('An error occurred.') . ' ' . $e->getMessage()])->withInput();

        }
    }
}