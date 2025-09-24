<?php

namespace App\Services\Admin;

use App\Models\EducationSystem as ObjModel;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class EducationSystemService extends BaseService
{
    protected string $folder = 'content/education_system';
    protected string $route = 'education_systems';

    public function __construct(ObjModel $objModel , protected \App\Models\Country $country)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
            ->editColumn('country', function ($obj) {
                if ($obj->country) {
                    $name = $obj->country->getTranslation('name', app()->getLocale());
                    return "<span class='badge rounded-pill bg-success text-white' style='opacity:0.7; padding:0.35em 0.75em;'>{$name}</span>";
                }
                return '';
            })

            ->editColumn('created_at', function ($obj) {
                    return $obj->created_at ? $obj->created_at->format('Y-m-d') : '';
                })
                ->editColumn('name', function ($obj) {
                    return $obj->getTranslation("name", app()->getLocale());
                })
                ->addColumn('action', function ($obj) {
                            $user = Auth::guard('admin')->user();
                            $buttons = '';

                            if ($user && $user->can("educationsystems_edit")) {
                                $buttons .= '
                                    <a href="' . route($this->route . '.edit', $obj->id) . '" 
                                    class="btn btn-info btn-sm rounded-pill me-1" 
                                    style="opacity:0.7 !important;" 
                                    title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>';
                            }

                            if ($user && $user->can("educationsystems_delete")) {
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
            "countries" => $this->country->get(),
        ]);
    }

    public function store($data)
    {
        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'EducationSystem');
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
            "countries" => $this->country->get(),
            'updateRoute' => route("{$this->route}.update", (int)$obj->id),
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'EducationSystem');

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