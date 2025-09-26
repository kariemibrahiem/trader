<?php

namespace App\Services\Admin;

use App\Models\Transaction as ObjModel;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class TransactionService extends BaseService
{
    protected string $folder = 'content/transaction';
    protected string $route = 'transactions';

    public function __construct(protected ObjModel $objModel)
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
                ->editColumn("teacher_id", function($obj){
                    return $obj->teacher ? $obj->teacher->name : trns("N/A");
                })
                ->editColumn("amount", function($obj){
                    return $obj->amount ? $obj->amount : trns("N/A");
                })
                ->addColumn('action', function ($obj) {
                            $user = Auth::guard('admin')->user();
                            $buttons = '';

                            if ($user && $user->can("transactions_edit")) {
                                $buttons .= '
                                    <a href="' . route($this->route . '.edit', $obj->id) . '" 
                                    class="btn btn-info btn-sm rounded-pill me-1" 
                                    style="opacity:0.7 !important;" 
                                    title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>';
                            }

                            if ($user && $user->can("transactions_delete")) {
                                $buttons .= '
                                    <button type="button" 
                                            class="btn btn-danger btn-sm rounded-pill delete-confirm" 
                                            data-url="' . route($this->route . '.destroy', $obj->id) . '" 
                                            style="opacity:0.7;" 
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>';
                            }
                             $buttons .= '
                                <a href="' . route("transactions.report", ["id" => $obj->id]) . '" 
                                class="btn btn-success btn-sm rounded-pill me-1" 
                                style="opacity:0.7;" 
                                title="Print">
                                    <i class="fas fa-print"></i>
                                </a>';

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
        return view("content.404");
    }

    public function store($data)
    {
        return view("content.404");
    }

    public function edit($obj)
    {
        return view("content.404");
    }

    public function update($data, $id)
    {
       return view("content.404");
    }

   public function report($request)
    {

        if(isset($request->id)){
            $transactions = $this->objModel->where("id",$request->id)->get();
        }else{
            $transactions = $this->objModel->get();
        }
        return view($this->folder . '/partials/report', [
            'transactions' => $transactions,
            'teachers' => \App\Models\Teacher::all(),
            'route' => $this->route,
        ]);
    }


}