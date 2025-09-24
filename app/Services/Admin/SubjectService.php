<?php

namespace App\Services\Admin;

use App\Models\EducationLevel;
use App\Models\Subject as ObjModel;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class SubjectService extends BaseService
{
    protected string $folder = 'content/subject';
    protected string $route = 'subjects';

    public function __construct(ObjModel $objModel , protected EducationLevel $educationLevelModel)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->editColumn('image', function ($obj) {
                    return $this->imageDataTable($obj->image);
                })
                ->editColumn('education_level', function ($obj) {
                    return $obj->educationLevel ? $obj->educationLevel->getTranslation('name', app()->getLocale()) : '';
                })
                ->editColumn("name", function ($obj) {
                    return $obj->getTranslation("name", app()->getLocale());
                })
                ->addColumn('created_at', function ($obj) {
                    return $obj->created_at ? $obj->created_at->format('Y-m-d') : '';
                })
                ->addColumn('action', function ($obj) {
                            $user = Auth::guard('admin')->user();
                            $buttons = '';

                            if ($user && $user->can("subjects_edit")) {
                                $buttons .= '
                                    <a href="' . route($this->route . '.edit', $obj->id) . '" 
                                    class="btn btn-info btn-sm rounded-pill me-1" 
                                    style="opacity:0.7 !important;" 
                                    title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>';
                            }

                            if ($user && $user->can("subjects_delete")) {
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
        return view("{$this->folder}/partials/create", [
            'storeRoute' => route("{$this->route}.store"),
            "route" => $this->route,
            "educationLevels" => $this->educationLevelModel->all(),
        ]);
    }

    public function store($data)
    {
        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'Subject');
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
            "educationLevels" => $this->educationLevelModel->all(),
            'updateRoute' => route("{$this->route}.update", (int)$obj->id),
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'Subject');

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