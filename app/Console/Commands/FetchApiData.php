<?php

namespace App\Console\Commands;

use App\Models\Sale;
use App\Models\Order;
use App\Models\Stock;
use App\Models\Income;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class FetchApiData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'api:fetch 
                            {--type=all : Тип данных для получения (sales, orders, stocks, incomes, all)}
                            {--dateFrom= : Дата начала (Y-m-d)}
                            {--dateTo= : Дата окончания (Y-m-d)}
                            {--limit=500 : Лимит записей за запрос}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Получение данных с API и сохранение в БД';

    /**
     * API хост
     */
    private $apiHost = 'http://109.73.206.144:6969';

    /**
     * API ключ
     */
    private $apiKey = 'E6kUTYrYwZq2tN4QEtyzsbEBk3ie';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $type = $this->option('type');
        $dateFrom = $this->option('dateFrom') ?: Carbon::now()->subDays(30)->format('Y-m-d');
        $dateTo = $this->option('dateTo') ?: Carbon::now()->format('Y-m-d');
        $limit = (int) $this->option('limit');

        $this->info("Начало получения данных с API...");
        $this->info("Период: {$dateFrom} - {$dateTo}");

        if ($type === 'all' || $type === 'sales') {
            $this->fetchSales($dateFrom, $dateTo, $limit);
        }

        if ($type === 'all' || $type === 'orders') {
            $this->fetchOrders($dateFrom, $dateTo, $limit);
        }

        if ($type === 'all' || $type === 'stocks') {
            $this->fetchStocks($dateFrom, $limit);
        }

        if ($type === 'all' || $type === 'incomes') {
            $this->fetchIncomes($dateFrom, $dateTo, $limit);
        }

        $this->info("Завершено!");
        return 0;
    }

    /**
     * Получение данных о продажах
     */
    private function fetchSales($dateFrom, $dateTo, $limit)
    {
        $this->info("Получение данных о продажах...");
        $page = 1;
        $totalSaved = 0;

        do {
            $response = Http::get("{$this->apiHost}/api/sales", [
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
                'page' => $page,
                'limit' => $limit,
                'key' => $this->apiKey,
            ]);

            if (!$response->successful()) {
                $this->error("Ошибка при получении данных о продажах: " . $response->status());
                Log::error("API Error - Sales", ['status' => $response->status(), 'body' => $response->body()]);
                break;
            }

            $data = $response->json();
            $items = $data['data'] ?? [];

            foreach ($items as $item) {
                try {
                    Sale::updateOrCreate(
                        ['saleID' => $item['saleID'] ?? null, 'date' => $item['date'] ?? null],
                        $this->prepareSaleData($item)
                    );
                    $totalSaved++;
                } catch (\Exception $e) {
                    $this->warn("Ошибка при сохранении продажи: " . $e->getMessage());
                    Log::error("Save Error - Sale", ['item' => $item, 'error' => $e->getMessage()]);
                }
            }

            $this->info("Страница {$page}: получено " . count($items) . " записей, всего сохранено: {$totalSaved}");

            $page++;
            $hasMore = isset($data['links']['next']) && $data['links']['next'] !== null;

        } while ($hasMore && count($items) > 0);

        $this->info("Продажи: всего сохранено {$totalSaved} записей");
    }

    /**
     * Получение данных о заказах
     */
    private function fetchOrders($dateFrom, $dateTo, $limit)
    {
        $this->info("Получение данных о заказах...");
        $page = 1;
        $totalSaved = 0;

        do {
            $response = Http::get("{$this->apiHost}/api/orders", [
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
                'page' => $page,
                'limit' => $limit,
                'key' => $this->apiKey,
            ]);

            if (!$response->successful()) {
                $this->error("Ошибка при получении данных о заказах: " . $response->status());
                Log::error("API Error - Orders", ['status' => $response->status(), 'body' => $response->body()]);
                break;
            }

            $data = $response->json();
            $items = $data['data'] ?? [];

            foreach ($items as $item) {
                try {
                    Order::updateOrCreate(
                        ['gNumber' => $item['gNumber'] ?? null, 'date' => $item['date'] ?? null],
                        $this->prepareOrderData($item)
                    );
                    $totalSaved++;
                } catch (\Exception $e) {
                    $this->warn("Ошибка при сохранении заказа: " . $e->getMessage());
                    Log::error("Save Error - Order", ['item' => $item, 'error' => $e->getMessage()]);
                }
            }

            $this->info("Страница {$page}: получено " . count($items) . " записей, всего сохранено: {$totalSaved}");

            $page++;
            $hasMore = isset($data['links']['next']) && $data['links']['next'] !== null;

        } while ($hasMore && count($items) > 0);

        $this->info("Заказы: всего сохранено {$totalSaved} записей");
    }

    /**
     * Получение данных о складах
     */
    private function fetchStocks($dateFrom, $limit)
    {
        $this->info("Получение данных о складах...");
        $page = 1;
        $totalSaved = 0;

        do {
            $response = Http::get("{$this->apiHost}/api/stocks", [
                'dateFrom' => $dateFrom,
                'page' => $page,
                'limit' => $limit,
                'key' => $this->apiKey,
            ]);

            if (!$response->successful()) {
                $this->error("Ошибка при получении данных о складах: " . $response->status());
                Log::error("API Error - Stocks", ['status' => $response->status(), 'body' => $response->body()]);
                break;
            }

            $data = $response->json();
            $items = $data['data'] ?? [];

            foreach ($items as $item) {
                try {
                    Stock::updateOrCreate(
                        [
                            'nmId' => $item['nmId'] ?? null,
                            'barcode' => $item['barcode'] ?? null,
                            'warehouseName' => $item['warehouseName'] ?? null,
                        ],
                        $this->prepareStockData($item)
                    );
                    $totalSaved++;
                } catch (\Exception $e) {
                    $this->warn("Ошибка при сохранении склада: " . $e->getMessage());
                    Log::error("Save Error - Stock", ['item' => $item, 'error' => $e->getMessage()]);
                }
            }

            $this->info("Страница {$page}: получено " . count($items) . " записей, всего сохранено: {$totalSaved}");

            $page++;
            $hasMore = isset($data['links']['next']) && $data['links']['next'] !== null;

        } while ($hasMore && count($items) > 0);

        $this->info("Склады: всего сохранено {$totalSaved} записей");
    }

    /**
     * Получение данных о доходах
     */
    private function fetchIncomes($dateFrom, $dateTo, $limit)
    {
        $this->info("Получение данных о доходах...");
        $page = 1;
        $totalSaved = 0;

        do {
            $response = Http::get("{$this->apiHost}/api/incomes", [
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
                'page' => $page,
                'limit' => $limit,
                'key' => $this->apiKey,
            ]);

            if (!$response->successful()) {
                $this->error("Ошибка при получении данных о доходах: " . $response->status());
                Log::error("API Error - Incomes", ['status' => $response->status(), 'body' => $response->body()]);
                break;
            }

            $data = $response->json();
            $items = $data['data'] ?? [];

            foreach ($items as $item) {
                try {
                    Income::updateOrCreate(
                        ['incomeID' => $item['incomeID'] ?? null, 'date' => $item['date'] ?? null],
                        $this->prepareIncomeData($item)
                    );
                    $totalSaved++;
                } catch (\Exception $e) {
                    $this->warn("Ошибка при сохранении дохода: " . $e->getMessage());
                    Log::error("Save Error - Income", ['item' => $item, 'error' => $e->getMessage()]);
                }
            }

            $this->info("Страница {$page}: получено " . count($items) . " записей, всего сохранено: {$totalSaved}");

            $page++;
            $hasMore = isset($data['links']['next']) && $data['links']['next'] !== null;

        } while ($hasMore && count($items) > 0);

        $this->info("Доходы: всего сохранено {$totalSaved} записей");
    }

    /**
     * Подготовка данных для сохранения продажи
     */
    private function prepareSaleData($item)
    {
        return [
            'date' => isset($item['date']) ? Carbon::parse($item['date'])->format('Y-m-d') : null,
            'lastChangeDate' => isset($item['lastChangeDate']) ? Carbon::parse($item['lastChangeDate'])->format('Y-m-d H:i:s') : null,
            'warehouseName' => $item['warehouseName'] ?? null,
            'countryName' => $item['countryName'] ?? null,
            'oblastOkrugName' => $item['oblastOkrugName'] ?? null,
            'regionName' => $item['regionName'] ?? null,
            'supplierArticle' => $item['supplierArticle'] ?? null,
            'nmId' => $item['nmId'] ?? null,
            'barcode' => $item['barcode'] ?? null,
            'category' => $item['category'] ?? null,
            'subject' => $item['subject'] ?? null,
            'brand' => $item['brand'] ?? null,
            'techSize' => $item['techSize'] ?? null,
            'incomeID' => $item['incomeID'] ?? null,
            'isSupply' => $item['isSupply'] ?? false,
            'isRealization' => $item['isRealization'] ?? false,
            'totalPrice' => $item['totalPrice'] ?? null,
            'discountPercent' => $item['discountPercent'] ?? null,
            'spp' => $item['spp'] ?? null,
            'finishedPrice' => $item['finishedPrice'] ?? null,
            'priceWithDisc' => $item['priceWithDisc'] ?? null,
            'saleID' => $item['saleID'] ?? null,
            'orderType' => $item['orderType'] ?? null,
            'sticker' => isset($item['sticker']) ? Carbon::parse($item['sticker'])->format('Y-m-d H:i:s') : null,
            'gNumber' => $item['gNumber'] ?? null,
            'srid' => $item['srid'] ?? null,
            'data' => json_encode($item),
        ];
    }

    /**
     * Подготовка данных для сохранения заказа
     */
    private function prepareOrderData($item)
    {
        return [
            'date' => isset($item['date']) ? Carbon::parse($item['date'])->format('Y-m-d') : null,
            'lastChangeDate' => isset($item['lastChangeDate']) ? Carbon::parse($item['lastChangeDate'])->format('Y-m-d H:i:s') : null,
            'warehouseName' => $item['warehouseName'] ?? null,
            'countryName' => $item['countryName'] ?? null,
            'oblastOkrugName' => $item['oblastOkrugName'] ?? null,
            'regionName' => $item['regionName'] ?? null,
            'supplierArticle' => $item['supplierArticle'] ?? null,
            'nmId' => $item['nmId'] ?? null,
            'barcode' => $item['barcode'] ?? null,
            'category' => $item['category'] ?? null,
            'subject' => $item['subject'] ?? null,
            'brand' => $item['brand'] ?? null,
            'techSize' => $item['techSize'] ?? null,
            'incomeID' => $item['incomeID'] ?? null,
            'isSupply' => $item['isSupply'] ?? false,
            'isRealization' => $item['isRealization'] ?? false,
            'isCancel' => $item['isCancel'] ?? false,
            'cancelDate' => isset($item['cancelDate']) ? Carbon::parse($item['cancelDate'])->format('Y-m-d H:i:s') : null,
            'orderType' => $item['orderType'] ?? null,
            'sticker' => $item['sticker'] ?? null,
            'gNumber' => $item['gNumber'] ?? null,
            'srid' => $item['srid'] ?? null,
            'data' => json_encode($item),
        ];
    }

    /**
     * Подготовка данных для сохранения склада
     */
    private function prepareStockData($item)
    {
        return [
            'lastChangeDate' => isset($item['lastChangeDate']) ? Carbon::parse($item['lastChangeDate'])->format('Y-m-d H:i:s') : null,
            'supplierArticle' => $item['supplierArticle'] ?? null,
            'techSize' => $item['techSize'] ?? null,
            'barcode' => $item['barcode'] ?? null,
            'quantity' => $item['quantity'] ?? 0,
            'isSupply' => $item['isSupply'] ?? false,
            'isRealization' => $item['isRealization'] ?? false,
            'quantityFull' => $item['quantityFull'] ?? 0,
            'warehouseName' => $item['warehouseName'] ?? null,
            'inWayToClient' => $item['inWayToClient'] ?? 0,
            'inWayFromClient' => $item['inWayFromClient'] ?? 0,
            'nmId' => $item['nmId'] ?? null,
            'subject' => $item['subject'] ?? null,
            'category' => $item['category'] ?? null,
            'daysOnSite' => $item['daysOnSite'] ?? 0,
            'brand' => $item['brand'] ?? null,
            'SCCode' => $item['SCCode'] ?? null,
            'Price' => $item['Price'] ?? null,
            'Discount' => $item['Discount'] ?? null,
            'data' => json_encode($item),
        ];
    }

    /**
     * Подготовка данных для сохранения дохода
     */
    private function prepareIncomeData($item)
    {
        return [
            'date' => isset($item['date']) ? Carbon::parse($item['date'])->format('Y-m-d') : null,
            'lastChangeDate' => isset($item['lastChangeDate']) ? Carbon::parse($item['lastChangeDate'])->format('Y-m-d H:i:s') : null,
            'supplierArticle' => $item['supplierArticle'] ?? null,
            'techSize' => $item['techSize'] ?? null,
            'barcode' => $item['barcode'] ?? null,
            'quantity' => $item['quantity'] ?? 0,
            'totalPrice' => $item['totalPrice'] ?? null,
            'dateClose' => isset($item['dateClose']) ? Carbon::parse($item['dateClose'])->format('Y-m-d H:i:s') : null,
            'warehouseName' => $item['warehouseName'] ?? null,
            'nmId' => $item['nmId'] ?? null,
            'giId' => $item['giId'] ?? null,
            'subject' => $item['subject'] ?? null,
            'category' => $item['category'] ?? null,
            'brand' => $item['brand'] ?? null,
            'isSupply' => $item['isSupply'] ?? false,
            'isRealization' => $item['isRealization'] ?? false,
            'incomeID' => $item['incomeID'] ?? null,
            'data' => json_encode($item),
        ];
    }
}

