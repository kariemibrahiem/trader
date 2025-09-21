<?php

    namespace App\Services\Admin;

    use App\Models\User;
    use App\Services\BaseService;
    use Exception;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Mail;
    use Yajra\DataTables\DataTables;

    class UserService extends BaseService
    {
        protected string $folder = 'content.users';
        protected string $route = 'users';

        public function __construct(protected User $objModel, protected Mail $mail)
        {
            parent::__construct($objModel);
        }

        public function index($request)
        {
            if ($request->ajax()) {
                $query = $this->model->query();

                    return DataTables::of($query)
                        ->editColumn('name', fn($obj) => $obj->name)
                        ->editColumn('email', fn($obj) => $obj->email)
                        ->editColumn('created_at', fn($obj) => $obj->created_at->format("Y-m-d"))
                        ->editColumn('status', fn($obj) => $this->statusDatatable($obj))
                        ->editColumn('image', function($obj){
                            return $this->imageDataTable($obj->image);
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
                        ->editColumn('image', function ($obj) {
                            if ($obj->image == null) {
                                $photo = getFileWithName($obj->name);
                                return '<a href="#" class="nav-link pl-2 pr-2 mt-2 leading-none d-flex">
                                            <span>
                                                <img src="' . $photo . '" alt="profile-user"
                                                    class="avatar ml-xl-3 profile-user brround cover-image">
                                            </span>
                                        </a>';
                            }
                            return $this->imageDataTable($obj->image);
                        })
                        ->addIndexColumn()
                        ->escapeColumns([])
                        ->make(true);
                }

            return view($this->folder . '/index', [
                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns($this->route),
                'route' => $this->route,
            ]);
        }



        public function create(){
            return view($this->folder . "/patials/create");
        }

        // public function store($request){
        //     try{


        //         if($request["image"]){
        //             $request["image"] = $this->handleFile($request["image"] , $this->route , "image");
        //         }

        //         $this->createData($request->only($this->objModel->getFillable()));

        //         toastr()->success(trns("createing success"));
        //         return redirect()->route("users.index");
        //     }catch(Exception $e){
        //         toastr()->error(trns("store field" . $e));
        //         return redirect()->back();
        //     }
        // }
        public function store($request)
        {
            $data = $request->validated(); 

            if ($request->hasFile('image')) {
                $data['image'] = $this->handleFile($request->file('image'), $this->route, 'image');
            }

            $data['status'] = 1;

            if (isset($data['password'])) {
                $data['password'] = bcrypt($data['password']);
            }

            try {
                $this->createData($data);
                return redirect()->route("{$this->route}.index");
            } catch (\Exception $e) {
                return redirect()->back()->withErrors(['error' => $e->getMessage()]);
            }
}


        public function edit($id){
            try {
                $user = $this->model->findOrFail($id);
                return view($this->folder . "/patials/edit", [
                    'user' => $user,
                    'route' => $this->route,
                ]);
            }
            catch (Exception $e) {
                toastr()->error(trns("edit field" . $e));
                return redirect()->back();
            }
        }

        public function update($request, $id)
        {
            $oldObj = $this->getById($id);
            $data = $request->validated(); 

            if (isset($data['image'])) {
                $data['image'] = $this->handleFile($request->file('image'), $this->route, 'image');

                if ($oldObj->image) {
                    $this->deleteFile($oldObj->image);
                }
            } else {
                unset($data['image']);
            }

            if (empty($data['password'])) {
                unset($data['password']);
            } else {
                $data['password'] = bcrypt($data['password']);
            }

            $data['status'] = 1;

            try {
                $oldObj->update($data);
                return redirect()->route("{$this->route}.index");
            } catch (\Exception $e) {
                return redirect()->back()->withErrors(['error' => $e->getMessage()]);
            }
        }





        public function destroy($id){
            try {
                $user = $this->model->findOrFail($id);
              
                $user->delete();
                toastr()->success(trns("delete success"));
                return redirect()->route("users.index");
            } catch (Exception $e) {
                toastr()->error(trns("delete field" . $e));
                return redirect()->back();
            }
        }

    
    }