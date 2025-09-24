<?php

namespace App\Services\Admin;

use App\Models\EducationLevel;
use App\Models\Family as ObjModel;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class FamilyService extends BaseService
{
    protected string $folder = 'content/family';
    protected string $route = 'familys';

    public function __construct(ObjModel $objModel , protected EducationLevel $EducationLevel)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)

            ->editColumn('email_verified_at', function ($obj) {
                return $obj->email_verified_at ? $obj->email_verified_at->format('Y-m-d H:i:s') : "<p class='text-danger'>".trns('not_verified')."</p>";
            })
            ->editColumn("status", function ($obj) {
                return $this->statusDatatable($obj);
            })
            ->editColumn("email" , function ($obj) {
                return $obj->email ? $obj->email  : '-';
            })
            ->editColumn('profile_image', function ($obj) {
                return $this->imageDataTable($obj->profile_image);
            })  
            ->editColumn("education_level", function ($obj) {
                return $obj->educationLevel ? $obj->educationLevel->getTranslation('name', app()->getLocale()) : '';
            })
            ->editColumn('created_at', function ($obj) {
                    return $obj->created_at ? $obj->created_at->format('Y-m-d') : '';
                })
                ->editColumn("status" , function ($obj) {
                    return $this->statusDatatable($obj);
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
        return view("{$this->folder}/partials/create", [
            'storeRoute' => route("{$this->route}.store"),
            'educationLevels' => $this->EducationLevel->get(), 
            'genders' => \App\Enums\GenderTypesEnums::cases(),  
        ]);
    }


    public function store(array $data)
    {
        if (isset($data['profile_image'])) {
            $data['profile_image'] = $this->handleFile($data['profile_image'], 'Family');
        }

        // Hash password
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        try {
            $this->createData($data); // assuming this saves the data
            return redirect()->route("{$this->route}.index");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function edit($obj)
    {
        return view("{$this->folder}/partials/edit", [
            'obj' => $obj,
            'updateRoute' => route("{$this->route}.update", (int)$obj->id),
            'educationLevels' => $this->EducationLevel->get(),
            'genders' => \App\Enums\GenderTypesEnums::cases(),
        ]);
    }

    public function update(array $data, $id)
    {
        $oldObj = $this->getById($id);

        // Handle profile image update
        if (isset($data['profile_image'])) {
            $data['profile_image'] = $this->handleFile($data['profile_image'], 'Family');

            if ($oldObj->profile_image) {
                $this->deleteFile($oldObj->profile_image);
            }
        }

        // Hash password if updating
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']); // avoid overwriting with null
        }

        try {
            $oldObj->update($data);
            return redirect()->route("{$this->route}.index");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}