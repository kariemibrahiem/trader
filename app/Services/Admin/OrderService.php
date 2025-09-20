<?php

namespace App\Services\Admin;

use App\Models\Order as ObjModel;
use App\Models\Student;
use App\Models\Transaction;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class OrderService extends BaseService
{
    protected string $folder = 'content/order';
    protected string $route = 'orders';

    public function __construct(ObjModel $objModel , protected Student $student , protected Transaction $transaction )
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
                ->editColumn('status', function ($obj) {
                    return match($obj->status) {
                        'pending' => '<span class="badge bg-warning">'.trns("Pending").'</span>',
                        'success' => '<span class="badge bg-success">'.trns("Success").'</span>',
                        'failed' => '<span class="badge bg-danger">'.trns("Failed").'</span>',
                        'refunded' => '<span class="badge bg-info">'.trns("Refunded").'</span>',
                        'cancelled' => '<span class="badge bg-secondary">'.trns("Cancelled").'</span>',
                        default => '<span class="badge bg-light text-dark">'.trns("Unknown").'</span>',
                    };
                })
                ->editColumn("student_id", function($obj){
                    return $obj->student ? $obj->student->name : trns("N/A");
                })
                ->editColumn("transaction_id", function($obj){
                    return $obj->transaction_id ?? trns("N/A");
                })
                ->editColumn("paymob_order_id", function($obj){
                    return $obj->paymob_order_id ?? trns("N/A");
                })
                ->addColumn('action', function ($obj) {
                            $user = Auth::guard('admin')->user();
                            $buttons = '';

                            if ($user && $user->can("orders_edit")) {
                                $buttons .= '
                                    <a href="' . route($this->route . '.edit', $obj->id) . '" 
                                    class="btn btn-info btn-sm rounded-pill me-1" 
                                    style="opacity:0.7 !important;" 
                                    title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>';
                            }

                            if ($user && $user->can("orders_delete")) {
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
}