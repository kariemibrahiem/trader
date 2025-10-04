<?php

namespace App\Http\Controllers\v1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiTrait;
use App\Models\Symbol;
use Illuminate\Http\Request;

class SymbolController extends Controller
{
    use ApiTrait;

    public function __construct(protected Symbol $symbol)
    {
        
    }


    public function symbols()
    {
        try {
            $symbols = $this->symbol->all();
            return $this->successResponse(['symbols' => $symbols], 'Symbols retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve symbols', 500);
        }
    }
}
