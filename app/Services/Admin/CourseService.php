<?php

namespace App\Services\Admin;

use App\Enums\CourseLevelsEnums;
use App\Models\Course as ObjModel;
use App\Models\CourseDiscount;
use App\Models\SubCategory;
use App\Models\Teacher;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class CourseService extends BaseService
{
    protected string $folder = 'content/course';
    protected string $route = 'courses';

    public function __construct(ObjModel $objModel , protected CourseDiscount $courseDiscountModel , protected Teacher $teacherModel , protected SubCategory $subCategoryModel)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
            ->editColumn("sub_category_id", function ($obj) {
                return $obj->subCategory?->getTranslation('name', app()->getLocale()) ?? '-';
            })
            ->editColumn("teacher_id", function ($obj) {
                return $obj->teacher?->name ?? '-';
            })
            ->editColumn("created_at", function ($obj) {
                return $obj->created_at->format('Y-m-d');
            })
            ->editColumn("image", function ($obj) {
                return $this->imageDataTable($obj->image);
            })
            ->editColumn("title", function ($obj) {
                return $obj->getTranslation("title", app()->getLocale());
            })
            ->addColumn("student_count", function ($obj) {
                return $obj->enrollments()->count();
            })
            ->editColumn("description", function ($obj) {
                return $obj->getTranslation("description", app()->getLocale());
            })
            ->editColumn("discount_id", function ($obj) {
                return $obj->discount?->getTranslation('title', app()->getLocale()) ?? '-';
            })
            ->addColumn('action', function ($obj) {
                $user = Auth::guard('admin')->user();
                $buttons = '';

                            if ($user && $user->can("courses_edit")) {
                                $buttons .= '
                                    <a href="' . route($this->route . '.edit', $obj->id) . '" 
                                    class="btn btn-info btn-sm rounded-pill me-1" 
                                    style="opacity:0.7 !important;" 
                                    title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>';
                            }

                            if ($user && $user->can("courses_delete")) {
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
            "teachers" => $this->teacherModel->all(),
            "subCategories" => $this->subCategoryModel->all(),
            "levels" => CourseLevelsEnums::cases(),
            "courseDiscounts" => $this->courseDiscountModel->get(),
            
        ]);
    }

    public function store($data)
    {
        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'Course');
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
            "teachers" => $this->teacherModel->all(),
            "subCategories" => $this->subCategoryModel->all(),
            'updateRoute' => route("{$this->route}.update", (int)$obj->id),
            "levels" => CourseLevelsEnums::cases(),
            "courseDiscounts" => $this->courseDiscountModel->get(),
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'Course');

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