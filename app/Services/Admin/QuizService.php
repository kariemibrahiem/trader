<?php

namespace App\Services\Admin;

use App\Models\Quiz as ObjModel;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class QuizService extends BaseService
{
    protected string $folder = 'content/quiz';
    protected string $route = 'quizs';

    public function __construct(ObjModel $objModel , protected \App\Models\Teacher $teacher , protected \App\Models\Subject $subject , protected \App\Models\EducationLevel $educationLevel)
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
            ->editColumn("teacher_id", function($obj){
                return $obj->teacher ? $obj->teacher->name : '';
            })
            ->editColumn("subject_id", function($obj){
                return $obj->subject ? $obj->subject->getTranslation('name', app()->getLocale()) : '';
            })
            ->editColumn("education_level_id", function($obj){
                return $obj->educationLevel ? $obj->educationLevel->getTranslation('name', app()->getLocale()) : '';
            })
            ->editColumn("date", function($obj){
                return $obj->date ? \Carbon\Carbon::parse($obj->date)->format('Y-m-d') : '';
            })
            ->editColumn("time_limit" , function($obj){
                return $obj->time_limit . ' ' . trns('Minutes');
            })
            ->editColumn("start_time", function($obj) {
                return $obj->start_time 
                    ? \Carbon\Carbon::parse($obj->start_time)->format('h:i A') 
                    : '';
            })
            ->editColumn("title", function($obj) {
                return $obj->getTranslation('title', app()->getLocale());
            })
            ->editColumn("end_time", function($obj) {
                return $obj->end_time 
                    ? \Carbon\Carbon::parse($obj->end_time)->format('h:i A') 
                    : '';
            })

            ->addColumn('action', function ($obj) {
                $user = Auth::guard('admin')->user();
                $buttons = '';

                            if ($user && $user->can("quizs_edit")) {
                                $buttons .= '
                                    <a href="' . route($this->route . '.edit', $obj->id) . '" 
                                    class="btn btn-info btn-sm rounded-pill me-1" 
                                    style="opacity:0.7 !important;" 
                                    title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>';
                            }

                            if ($user && $user->can("quizs_delete")) {
                                $buttons .= '
                                    <button type="button" 
                                            class="btn btn-danger btn-sm rounded-pill delete-confirm" 
                                            data-url="' . route($this->route . '.destroy', $obj->id) . '" 
                                            style="opacity:0.7;" 
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>';
                            }
                        if ($user && $user->can("questions_read")) {
                            $buttons .= '
                            <button type="button" 
                                    class="btn btn-primary btn-sm rounded-pill" 
                                    style="opacity:0.7;" 
                                    title="View Questions"
                                    onclick="window.location.href=\'' . route("questions.index") . '?quiz_id=' . $obj->id . '\'">
                                ' . trns("questions") . '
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
            "subjects" => $this->subject->get(),
            "educationLevels" => $this->educationLevel->get(),
        ]);
    }

    public function store($data)
    {
        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'Quiz');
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
            "subjects" => $this->subject->get(),
            "educationLevels" => $this->educationLevel->get(),
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'Quiz');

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