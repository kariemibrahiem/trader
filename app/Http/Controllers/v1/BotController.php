<?php

namespace App\Http\Controllers\v1;

use App\Enums\StrategyEnum;
use App\Http\Controllers\Controller;
use App\Http\Traits\ApiTrait;
use App\Jobs\BotRunJob;
use App\Models\Bot;
use App\Services\Strategies\TradingService;
use Illuminate\Http\Request;

class BotController extends Controller
{
    use ApiTrait;
    public function __construct(protected Bot $bot , protected TradingService $tradingService , protected BotRunJob $BotRunJob)
    {
        
    }

    public function bots()
    {
        try {
            $bots = $this->bot->where("user_id" , auth("user-api")->id())->paginate();
            return $this->successResponse(['bots' => $bots], 'Bots retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve bots', 500);
        }
    }



    public function store(Request $request)
    {
        $data = $request->validate([
            'status' => 'nullable|boolean',
            'capital' => 'nullable|numeric|min:1',
            'strategy' => 'nullable|string|in:grid,dca', 
            'trading_account_id' => 'nullable|integer|exists:trading_accounts,id',
            'symbol_id' => 'nullable|integer|exists:symbols,id',
            'start_price' => 'nullable|numeric|min:0',
            'grid_levels' => 'nullable|integer|min:1',
            'spread' => 'nullable|numeric|min:0',
        ]);

        try {
            $bot = Bot::create([
                'user_id' => auth("user-api")->id(),
                'status' => $data['status'] ?? 1,
                'capital' => $data['capital'] ?? 1000,
                'strategy' => strtolower($data['strategy'] ?? 'grid'),
                'trading_account_id' => $data['trading_account_id'] ?? 1,
                'symbol_id' => $data['symbol_id'] ?? 1,
                'start_price' => $data['start_price'] ?? 1.0,
                'grid_levels' => $data['grid_levels'] ?? 5,
                'spread' => $data['spread'] ?? 0.5,
                'order_size' => ($data['capital'] ?? 1000) / max($data['grid_levels'] ?? 5, 1),
                'profit' => 0,
            ]);

            switch ($bot->strategy) {
                case StrategyEnum::GRID->value:
                    $strategyClass = \App\Services\Strategies\GridStrategy::class;
                    break;
                case StrategyEnum::DCA->value:
                    $strategyClass = \App\Services\Strategies\DCAStrategy::class;
                    break;
                default:
                    $strategyClass = \App\Services\Strategies\DCAStrategy::class;
            }

            // $service = new \App\Services\Strategies\TradingService(app($strategyClass));

            // $result = $service->run($bot);

            $this->BotRunJob::dispatch($bot->id);


            return $this->successResponse(['bot' => $bot], 'Bot created successfully and scheduled to run', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create bot: ' . $e->getMessage(), 500);
        }
    }

}
