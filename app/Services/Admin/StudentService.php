<?php

namespace App\Services\Admin;

use App\Models\EducationLevel;
use App\Models\Student as ObjModel;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class StudentService extends BaseService
{
    protected string $folder = 'content/student';
    protected string $route = 'students';

    public function __construct(protected ObjModel $objModel , protected EducationLevel $educationLevel)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->objModel->with('educationLevel')->get();
            return DataTables::of($obj)
            ->editColumn("name", function ($obj) {
                return $obj->name ? $obj->getTranslation("name" , app()->getLocale()) : '';
            })
            ->editColumn("description", function ($obj) {
                return $obj->description ? \Illuminate\Support\Str::limit($obj->getTranslation("description" , app()->getLocale()), 50) : '';
            })
            ->editColumn("status" , function ($obj) {
                return $this->statusDatatable($obj);
            })
            ->editColumn("profile_image", function ($obj) {
                return $this->imageDatatable($obj->profile_image);
            })
            ->editColumn("education_level", function ($obj) {
                return $obj->educationLevel ? $obj->educationLevel->getTranslation("name" , app()->getLocale()) : '';
            })
            ->editColumn("created_at", function ($obj) {
                return $obj->created_at ? $obj->created_at->format("Y-m-d") : '';
            })
            ->editColumn("courses", function ($obj) {
                return "<button data-id=\"{$obj->id}\" 
                                class=\"btn btn-primary btn-sm rounded-pill me-1 view-courses\" 
                                title=\"View Courses\">
                            <i class=\"fas fa-book\"></i> ".$obj->enrollingCourses->count()."
                        </button>"; 
            })
            ->editColumn("lessons", function ($obj) {
                return "<button data-id=\"{$obj->id}\" 
                                class=\"btn btn-primary btn-sm rounded-pill me-1 view-lessons\" 
                                title=\"View Lessons\">
                            <i class=\"fas fa-book\"></i> ".$obj->enrollingLessons->count()."
                        </button>"; 
            })

                ->addColumn('action', function ($obj) {
                            $user = Auth::guard('admin')->user();
                            $buttons = '';

                            if ($user && $user->can("students_edit")) {
                                $buttons .= '
                                    <a href="' . route($this->route . '.edit', $obj->id) . '" 
                                    class="btn btn-info btn-sm rounded-pill me-1" 
                                    style="opacity:0.7 !important;" 
                                    title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>';
                            }

                            if ($user && $user->can("students_delete")) {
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
            "educationLevels" => $this->educationLevel->get(),
        ]);
    }

    public function getCourses($student)
    {

        $courses = $student->enrollingCourses;

        $html = '<table class="table table-bordered">';
        $html .= '<thead>
                    <tr>
                        <th>' . trns("Title") . '</th>
                        <th>' . trns("Subcategory") . '</th>
                        <th>' . trns("Teacher") . '</th>
                        <th>' . trns("Level") . '</th>
                    </tr>
                </thead><tbody>';

        foreach ($courses as $course) {
            $html .= '<tr>
                        <td>' . $course->title . '</td>
                        <td>' . ($course->subCategory->name ?? '-') . '</td>
                        <td>' . ($course->teacher->name ?? '-') . '</td>
                        <td>' . $course->level->value . '</td>
                    </tr>';
        }

        $html .= '</tbody></table>';

        return response()->json(['html' => $html]);
    }


    public function getLessons($student)
    {

        $lessons = $student->enrollingLessons;

        $html = '<table class="table table-bordered">';
        $html .= '<thead>
                    <tr>
                        <th>' . trns("Title") . '</th>
                        <th>' . trns("description") . '</th>
                        <th>' . trns("Teacher") . '</th>
                        <th>' . trns("price") . '</th>
                    </tr>
                </thead><tbody>';

        foreach ($lessons as $lesson) {
            $html .= '<tr>
                        <td>' . $lesson->getTranslation("title" , app()->getLocale()) . '</td>
                        <td>' . ($lesson->getTranslation("description" , app()->getLocale()) ?? '-') . '</td>
                        <td>' . ($lesson->teacher->name ?? '-') . '</td>
                        <td>' . $lesson->price . '</td>
                    </tr>';
        }

        $html .= '</tbody></table>';

        return response()->json(['html' => $html]);
    }

    public function store($data)
    {
        if (isset($data['profile_image'])) {
            $data['profile_image'] = $this->handleFile($data['profile_image'], 'Student');
        }

        $data["status"] = 1;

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
            "educationLevels" => $this->educationLevel->get(),
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['profile_image'])) {
            $data['profile_image'] = $this->handleFile($data['profile_image'], 'Student');

            if ($oldObj->profile_image) {
                $this->deleteFile($oldObj->profile_image);
            }
        }

        if($data["password"] == null){
            unset($data["password"]);
        }

        try {
            $oldObj->update($data);
            return redirect()->route("{$this->route}.index")->with(['success' => trns('The operation was successful.')]);

        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => trns('An error occurred.') . ' ' . $e->getMessage()])->withInput();

        }
    }
}