<?php

namespace App\Services\Admin;

use App\Models\Symbol as ObjModel;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class SymbolService extends BaseService
{
    protected string $folder = 'content/symbol';
    protected string $route = 'symbols';

    public function __construct(protected ObjModel $objModel)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
            ->editColumn("status", fn($obj) => $this->statusDatatable($obj))
                ->addColumn('action', function ($obj) {
                            $user = Auth::guard('admin')->user();
                            $buttons = '';

                            if ($user && $user->can($this->route . "_edit")) {
                                $buttons .= '
                                    <a href="' . route($this->route . '.edit', $obj->id) . '" 
                                    class="btn btn-sm btn-primary me-1" 
                                    title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>';
                            }

                            if ($user && $user->can($this->route . "_delete")) {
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
        ]);
    }

    public function store($data)
    {
        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'symbols');
        }

        try {
            $this->createData(collect($data)->only($this->objModel->getFillable())->toArray());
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
            $data['image'] = $this->handleFile($data['image'], 'symbols');
            if ($oldObj->image) $this->deleteFile($oldObj->image);
        }

        try {
            $oldObj->update(collect($data)->only($this->objModel->getFillable())->toArray());
            return redirect()->route("{$this->route}.index")->with(['success' => trns('The operation was successful.')]);
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => trns('An error occurred.') . ' ' . $e->getMessage()])->withInput();
        }
    }

    public function syncSymbols(){
        $apiKey = config('Binance.BINANCE_CONNECTION');
        if(!$apiKey){
            return false;
        }
        $client = new \GuzzleHttp\Client();

        try{
            $response = $client->request('GET' , $apiKey)
            ->getBody()
            ->getContents();
            $data = json_decode($response, true);

            if(isset($data['symbols']) && is_array($data['symbols'])){
                foreach($data['symbols'] as $symbolData){
                    $this->objModel->updateOrCreate(
                        ['name' => $symbolData['symbol']], // Unique key
                        [
                            'BinanceStatus'                   => $symbolData['status'],
                            'baseAsset'                => $symbolData['baseAsset'],
                            'baseAssetPrecision'       => $symbolData['baseAssetPrecision'],
                            'quoteAsset'               => $symbolData['quoteAsset'],
                            'quotePrecision'           => $symbolData['quotePrecision'],
                            'quoteAssetPrecision'      => $symbolData['quoteAssetPrecision'],
                            'baseCommissionPrecision'  => $symbolData['baseCommissionPrecision'],
                            'quoteCommissionPrecision' => $symbolData['quoteCommissionPrecision'],
                            'orderTypes'               => json_encode($symbolData['orderTypes']),
                            'filters'                  => json_encode($symbolData['filters']),
                            'icebergAllowed'           => $symbolData['icebergAllowed'],
                            'ocoAllowed'               => $symbolData['ocoAllowed'],
                            'otoAllowed'               => $symbolData['otoAllowed'],
                            'quoteOrderQtyMarketAllowed'=> $symbolData['quoteOrderQtyMarketAllowed'],
                            'allowTrailingStop'        => $symbolData['allowTrailingStop'],
                            'cancelReplaceAllowed'     => $symbolData['cancelReplaceAllowed'],
                            'amendAllowed'             => $symbolData['amendAllowed'],
                            'pegInstructionsAllowed'   => $symbolData['pegInstructionsAllowed'],
                            'isSpotTradingAllowed'     => $symbolData['isSpotTradingAllowed'],
                            'isMarginTradingAllowed'   => $symbolData['isMarginTradingAllowed'],
                            "status"                   => 1,
                        ]
                    );

                }
                \Log::error('Symbols synchronized successfully.');
                return true;
            }
        }catch(\Exception $e){
            // سجل الخطأ في اللوج
            \Log::error('Error fetching symbols from Binance: ' . $e->getMessage());
            return false;
        }
    }

}