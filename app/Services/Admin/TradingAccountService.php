<?php

namespace App\Services\Admin;

use App\Models\TradingAccount as ObjModel;
use App\Models\User;
use App\Services\BaseService;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class TradingAccountService extends BaseService
{
    protected string $folder = 'content/trading_account';
    protected string $route = 'trading_accounts';

    public function __construct(protected ObjModel $objModel , protected User $userModel)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->objModel->with('user');
            return DataTables::of($obj)
                            ->addColumn('user_id', function ($obj) {
                                return $obj->user ? $obj->user->name : '';
                            })
                            ->editColumn('status', function ($obj) {
                                return $this->statusDatatable($obj);
                            })
                            ->editColumn('created_at', function ($obj) {
                                return $obj->created_at ? Carbon::parse($obj->created_at)->format('Y-m-d') : '';
                            })
                            ->editColumn('last_sync', function ($obj) {
                                return $obj->last_sync ? Carbon::parse($obj->last_sync)->format('Y-m-d') : trns('Never');
                            })
                ->addColumn('action', function ($obj) {
                            $user = Auth::guard('admin')->user();
                            $buttons = '';

                            if ($user && $user->can("tradingaccounts_edit")) {
                                $buttons .= '
                                    <a href="' . route($this->route . '.edit', $obj->id) . '" 
                                    class="btn btn-sm btn-primary me-1" 
                                    title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>';
                            }

                            if ($user && $user->can("tradingaccounts_delete")) {
                                $buttons .= '
                                    <button type="button" 
                                            class="btn btn-sm btn-danger delete-confirm" 
                                            data-url="' . route($this->route . '.destroy', $obj->id) . '" 
                                            title="Delete">
                                        <i class="fas fa-trash-alt"></i>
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
            "users" => $this->userModel->all([ 'id', 'name'])
        ]);
    }

    public function store($data)
    {
        $data["last_sync"] = $data["last_sync"] ?? now();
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
            "users" => $this->userModel->all([ 'id', 'name'])
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        $data["last_sync"] = $data["last_sync"] ?? now();
      
        try {
            $oldObj->update($data);
            return redirect()->route("{$this->route}.index")->with(['success' => trns('The operation was successful.')]);

        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => trns('An error occurred.') . ' ' . $e->getMessage()])->withInput();

        }
    }
}