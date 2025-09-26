<?php

namespace App\Services\Admin;

use App\Models\Content as ObjModel;
use App\Models\Course;
use App\Models\Lesson;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class ContentService extends BaseService
{
    protected string $folder = 'content/content';
    protected string $route = 'contents';

    public function __construct(ObjModel $objModel , protected Course $Course , protected Lesson $Lesson)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
            ->editColumn("created_at", function ($obj) {
                            return $obj->created_at ? $obj->created_at->format('Y-m-d H:i:s') : '';
                        })
                        ->editColumn("title", function ($obj) {
                            return $obj->getTranslation('title', app()->getLocale());
                        })
                        ->editColumn("description", function ($obj) {
                            return $obj->description ? \Illuminate\Support\Str::limit($obj->getTranslation('description', app()->getLocale()), 50) : '';
                        })
                        ->addColumn('contentable_type', function ($obj) {
                            return class_basename($obj->contentable_type);
                        })
                        ->addColumn('content_name', function ($obj) {
                            return $obj->contentable ? $obj->contentable->title ?? $obj->contentable->name ?? '—' : '—';
                        })
                        ->addColumn('teacher', function($obj) {
                            return $obj->contentable && $obj->contentable->teacher
                                ? $obj->contentable->teacher->name
                                : '—';
                        })

                ->addColumn('action', function ($obj) {
                            $user = Auth::guard('admin')->user();
                            $buttons = '';

                            // if ($user && $user->can("contents_edit")) {
                            //     $buttons .= '
                            //         <a href="' . route($this->route . '.edit', $obj->id) . '" 
                            //         class="btn btn-info btn-sm rounded-pill me-1" 
                            //         style="opacity:0.7 !important;" 
                            //         title="Edit">
                            //             <i class="fas fa-edit"></i>
                            //         </a>';
                            // }

                            if ($user && $user->can("contents_delete")) {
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
        ]);
    }

    public function store($data)
    {
        // $data["contentable_type"] = $data["contentable_type"] == 0 ? App\Models\Lession::class : App\Models\Course::class;
       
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
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'Content');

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