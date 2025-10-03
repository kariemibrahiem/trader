<?php

namespace App\Services\Admin;

use App\Models\Setting as ObjModel;
use App\Models\Setting;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class SettingService extends BaseService
{
    protected string $folder = 'content/setting';
    protected string $route = 'settings';

    public function __construct(ObjModel $objModel , protected Setting $setting)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        return view($this->folder . '/index', [
            'createRoute' => route($this->route . '.create'),
            'bladeName' => "",
            'route' => $this->route,
            "settings" => $this->setting->first()
        ]);
    }

    public function create()
    {
        return view("{$this->folder}/partials/create", [
            'storeRoute' => route("{$this->route}.store"),
            "route" => $this->route,
        ]);
    }
    // public function store($data)
    // {
    //     try {
    //         $oldSettings = $this->setting->first();

    //         if (isset($data['logo']) && $data['logo'] instanceof \Illuminate\Http\UploadedFile) {
    //             $path = $this->handleFile($data['logo'], $this->route, 'logo');
    //             $data['logo'] = $path;
    //         } elseif ($oldSettings) {
    //             $data['logo'] = $oldSettings->logo;
    //         }

    //         if (isset($data['favicon']) && $data['favicon'] instanceof \Illuminate\Http\UploadedFile) {
    //             $path = $this->handleFile($data['favicon'], $this->route, 'favicon');
    //             $data['favicon'] = $path;
    //         } elseif ($oldSettings) {
    //             $data['favicon'] = $oldSettings->favicon; 
    //         }

    //         $this->setting->truncate();
    //         $this->createData($data);

    //         return redirect()
    //             ->route("{$this->route}.index")
    //             ->with('success', trns('Settings updated successfully'));

    //     } catch (\Exception $e) {
    //         return redirect()
    //             ->back()
    //             ->withInput()
    //             ->with('error', trns('An error occurred.') . ' ' . $e->getMessage());
    //     }
    // }



    public function store($data)
    {
        try {
            
            $model = $this->setting->first();
            $logo = $model ? $model->logo : null;
            $favicon = $model ? $model->favicon : null;

            if (isset($data['logo']) && $data['logo'] instanceof \Illuminate\Http\UploadedFile && !empty($data["logo"])) {
                $path = $this->handleFile($data['logo'], $this->route, 'logo');
                $data['logo'] = $path;
            } else {
                $data['logo'] = $logo;
            }

            if (isset($data['favicon']) && $data['favicon'] instanceof \Illuminate\Http\UploadedFile  && !empty($data["favicon"])) {
                $path = $this->handleFile($data['favicon'], $this->route, 'favicon');
                $data['favicon'] = $path;
            } else {
                $data['favicon'] = $favicon;
            }
            

            $this->setting->truncate();
            $this->createData($data);

            return response()->json([
                    "status" => 200,
                    'message' => trns('The operation was successful.'),
                ]);
                
        } catch (\Exception $e) {
            return response()->json([
                    "status" => 500,
                    'message' => trns('An error occurred.') . ' ' . $e->getMessage(),
                ]);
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
            $data['image'] = $this->handleFile($data['image'], 'Setting');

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