<?php

namespace App\Services\Admin;


use App\Models\EducationLevel;
use App\Models\Teacher as ObjModel;
use App\Services\BaseService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Yajra\DataTables\DataTables;

class TeacherService extends BaseService
{
    protected string $folder = 'content/teacher';
    protected string $route = 'teachers';

    public function __construct(protected ObjModel $objModel , protected EducationLevel $objEducationLevel , protected Request $request )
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
            ->editColumn('status', function ($obj) {
                return $this->statusDatatable($obj);
            })
            ->editColumn('profile_image', function ($obj) {
                return $this->imageDataTable($obj->profile_image);
            })
            ->editColumn("experince", function ($obj) {
                return $obj->experince ? $obj->experince  : '';
            })
            ->editColumn("description" , function ($obj) {
                return $this->subStrText($obj->description);
            })
            ->editColumn("education_level_id", function ($obj) {
                return $obj->educationLevel ? $obj->educationLevel->getTranslation('name' , app()->getLocale()) : '';
            })
            ->editColumn("status" , function ($obj) {
                return $this->statusDatatable($obj);
            })
            ->editColumn("cv", function ($obj) {
                if ($obj->cv) {
                    return '<a href="' . asset($obj->cv) . '" target="_blank" class="btn btn-sm btn-primary">Download</a>';
                }
                return '';
            })

            ->editColumn("email_verified_at", function ($obj) {
                return $obj->email_verified_at ? $obj->email_verified_at->format('Y-m-d') : trns('not_verified');
            })
            ->editColumn("course_type", function ($obj) {
                return $obj->course_type ? $obj->course_type : '';
            })
            ->editColumn('created_at', function ($obj) {
                    return $obj->created_at ? $obj->created_at->format('Y-m-d') : '';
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
        $educationLevels = $this->objEducationLevel->get();
        $genders = \App\Enums\GenderTypesEnums::cases();
        $courseTypes = \App\Enums\CourseTypesEnums::cases();

        return view("{$this->folder}.partials.create", [
            'storeRoute' => route("{$this->route}.store"),
            'educationLevels' => $educationLevels,
            'genders' => $genders,
            'courseTypes' => $courseTypes,
        ]);
    }


    public function store( $data)
    {

        if($data["profile_image"]){
            $data["profile_image"] = $this->handleFile($data["profile_image"] , $this->route , "image");
        }

        if($data["cv"]){
            $data["cv"] = $this->handleFile($data["cv"] , $this->route , "file");
        }

        if (isset($data['course_type'])) {
            if (is_array($data['course_type'])) {
                $data['course_type'] = implode(',', $data['course_type']);
            }
        }
        $data['status'] =  1;
        try {
            $this->createData($data);
            return redirect()->route("{$this->route}.index");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


    public function edit($model)
    {
        $teacher = $model;
        $educationLevels = $this->objEducationLevel->get();
        $genders = \App\Enums\GenderTypesEnums::cases();
        $courseTypes = \App\Enums\CourseTypesEnums::cases();

        return view("{$this->folder}.partials.edit", [
            'updateRoute'     => route("{$this->route}.update", $teacher->id),
            'teacher'         => $teacher,
            'educationLevels' => $educationLevels,
            'genders'         => $genders,
            'courseTypes'     => $courseTypes,
        ]);
    }


    public function update( $request, $id)
    {
        $data = $request;
        $oldObj = $this->getById($id);

        if(isset($data["password"]) && $data["password"]){
            $data["password"]  = $data['password'];
        }else{
            unset($data["password"]);
        }
        // Profile Image
        if (isset($data['profile_image'])) {
            $data["profile_image"] = $this->handleFile($data["profile_image"] , $this->route);

            if ($oldObj->profile_image) {
                $this->deleteFile($oldObj->profile_image);
            }
        }

        // CV
        if (isset($data['cv'])) {
            $data["cv"] = $this->handleFile($data["cv"] , $this->route);

            if ($oldObj->cv) {
                $this->deleteFile($oldObj->cv);
            }
        }
        if (isset($data['course_type']) && is_array($data['course_type'])) {
            $validCourseTypes = array_column(\App\Enums\CourseTypesEnums::cases(), 'value');
            $data['course_type'] = array_filter($data['course_type'], fn($value) => in_array($value, $validCourseTypes));
        }


        $data['status'] =  1;

        try {
            $oldObj->update($data);
            return redirect()->route("{$this->route}.index");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

}