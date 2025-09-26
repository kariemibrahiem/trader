<?php

namespace App\Services\Admin;

use App\Models\Lesson as ObjModel;
use App\Models\Teacher;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class LessonService extends BaseService
{
    protected string $folder = 'content/lesson';
    protected string $route = 'lessons';

    public function __construct(ObjModel $objModel , protected Teacher $teacher)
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
            ->editColumn('logo', function ($obj) {
                return $this->imageDataTable($obj->logo);
            })
            ->editColumn('teacher_id', function ($obj) {
                return $obj->teacher ? $obj->teacher->name : '';
            })
            ->editColumn("description", function($obj){
                return $obj->getTranslation("description", app()->getLocale());
            })
            ->addColumn("student_count", function($obj){
                return $obj->enrollments()->count();
            })
            ->editColumn("title", function($obj){
                return $obj->getTranslation("title", app()->getLocale());
            })
            ->addColumn('action', function ($obj) {
                $user = Auth::guard('admin')->user();
                $buttons = '';

                            if ($user && $user->can("lessons_edit")) {
                                $buttons .= '
                                    <a href="' . route($this->route . '.edit', $obj->id) . '" 
                                    class="btn btn-info btn-sm rounded-pill me-1" 
                                    style="opacity:0.7 !important;" 
                                    title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>';
                            }

                            if ($user && $user->can("lessons_delete")) {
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
            "teachers" => $this->teacher->get(),
        ]);
    }

    public function store($data)
    {
        if (isset($data['logo'])) {
            $data['logo'] = $this->handleFile($data['logo'], 'Lesson');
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
            "teachers" => $this->teacher->get(),
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['logo'])) {
            $data['logo'] = $this->handleFile($data['logo'], 'Lesson');

            if ($oldObj->logo) {
                $this->deleteFile($oldObj->logo);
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