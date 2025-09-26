<?php

namespace App\Services\Admin;

use App\Jobs\SendFirebaseNotification;
use App\Models\Notification as ObjModel;
use App\Services\BaseService;
use App\Traits\FirebaseNotification;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class NotificationService extends BaseService
{
    use FirebaseNotification;
    protected string $folder = 'content/notification';
    protected string $route = 'notifications';

    public function __construct(protected ObjModel $objModel)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        return view("{$this->folder}/partials/create", [
                'storeRoute' => route("{$this->route}.store"),
                "route" => $this->route,
                "models" => [\App\Models\User::class, \App\Models\Teacher::class, \App\Models\Student::class],
                "modelInstances" => [],
            ]);
    }


    public function create()
    {
        return view("{$this->folder}/partials/create", [
            'storeRoute' => route("{$this->route}.store"),
            "route" => $this->route,
            "models" => [\App\Models\User::class, \App\Models\Teacher::class, \App\Models\Student::class],
            "modelInstances" => [],
        ]);
    }

 public function store($data)
    {
        try {
            $notification = $this->objModel->create([
                'title' => $data['title'],
                'message' => $data['message'],
            ]);

            $modelType = $data['model']; 
            $modelIds = $data['model_ids'];

            if (class_exists($modelType)) {
                $notification->models($modelType)->sync($modelIds);

                $fcmData = [
                    'title' => $data['title'],
                    'body' => $data['message'],
                    'reference_id' => $notification->id,
                    'reference_table' => 'notifications',
                ];

                foreach ($modelIds as $id) {
                    SendFirebaseNotification::dispatch($fcmData , $id);
                }
            } else {
                throw new \Exception('Invalid model type.');
            }

            return response()->json([
                'status' => 'success',
                'message' => trns('The operation was successful.'),
                'redirect' => route("{$this->route}.index")
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => trns('An error occurred.') . ' ' . $e->getMessage()
            ], 500);
        }
    }


    public function edit($obj)
    {
        return view("{$this->folder}/partials/create", [
            'storeRoute' => route("{$this->route}.store"),
            "route" => $this->route,
            "models" => [\App\Models\User::class, \App\Models\Teacher::class, \App\Models\Student::class],
            "modelInstances" => [],
        ]);
    }

    public function update($data, $id)
    {
        try {
            $notification = $this->objModel->create([
                'title' => $data['title'],
                'message' => $data['message'],
            ]);

            $modelType = $data['model']; 
            $modelIds = $data['model_ids'];

            if (class_exists($modelType)) {
                $notification->models($modelType)->sync($modelIds);

                $fcmData = [
                    'title' => $data['title'],
                    'body' => $data['message'],
                    'reference_id' => $notification->id,
                    'reference_table' => 'notifications',
                ];

                foreach ($modelIds as $id) {
                    SendFirebaseNotification::dispatch($fcmData , $id);
                }
            } else {
                throw new \Exception('Invalid model type.');
            }

            return response()->json([
                'status' => 'success',
                'message' => trns('The operation was successful.'),
                'redirect' => route("{$this->route}.index")
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => trns('An error occurred.') . ' ' . $e->getMessage()
            ], 500);
        }
    }


    public function getModelInstances($request)
    {
        $modelType = $request->input('model_type');

        // تحقق من أن الـ class موجود
        if (!class_exists($modelType)) {
            return response()->json(['error' => 'Invalid model type'], 400);
        }

        // جلب كل الـ instances مع id و name
        $instances = $modelType::select('id', 'name')->get();

        return response()->json($instances);
    }
}