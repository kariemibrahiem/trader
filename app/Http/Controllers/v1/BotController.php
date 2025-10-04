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
            $bots = $this->bot->where("user_id" , auth("user-api")->id())->get();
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
            'buy_grid_levels' => 'nullable|integer|min:1',
            'sell_grid_levels' => 'nullable|integer|min:1',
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
                'buy_grid_levels' => $data['buy_grid_levels'] ?? 5,
                'sell_grid_levels' => $data['sell_grid_levels'] ?? 5,
                'spread' => $data['spread'] ?? 0.5,
                'order_size' => ($data['capital'] ?? 1000) / max(($data['sell_grid_levels'] + $data["buy_grid_levels"] ) ?? 5, 1),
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

            $this->BotRunJob::dispatch($bot);


            return $this->successResponse(['bot' => $bot], 'Bot created successfully and scheduled to run', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create bot: ' . $e->getMessage(), 500);
        }
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|integer|exists:bots,id',
            'status' => 'nullable|boolean',
            'capital' => 'nullable|numeric|min:1',
            'strategy' => 'nullable|string|in:grid,dca', 
            'trading_account_id' => 'nullable|integer|exists:trading_accounts,id',
            'symbol_id' => 'nullable|integer|exists:symbols,id',
            'start_price' => 'nullable|numeric|min:0',
            'sell_grid_levels' => 'nullable|integer|min:1',
            'buy_grid_levels' => 'nullable|integer|min:1',
            'spread' => 'nullable|numeric|min:0',
        ]);

        try {
            $bot = $this->bot->where("id", $data['id'])->where("user_id", auth("user-api")->id())->first();

            if (!$bot) {
                return $this->errorResponse('Bot not found', 404);
            }

            $updateData = array_filter($data, fn($value) => !is_null($value) && $value !== '' && $value !== $bot->getAttribute(array_search($value, $data)), ARRAY_FILTER_USE_BOTH);
            if (isset($updateData['strategy'])) {
                $updateData['strategy'] = strtolower($updateData['strategy']);
            }
            if (isset($updateData['capital']) || isset($updateData['grid_levels'])) {
                $capital = $updateData['capital'] ?? $bot->capital;
                $gridLevels = $updateData['grid_levels'] ?? $bot->grid_levels;
                $updateData['order_size'] = $capital / max($gridLevels, 1);
            }

            $bot->update($updateData);

            return $this->successResponse(['bot' => $bot], 'Bot updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update bot: ' . $e->getMessage(), 500);
        }
    }

}
