<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use DateTimeImmutable;
use DateTimeZone;

class SalesReport
{
    private const MONTHS = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];

    // START Rekap penjualan
    public function forPeriod(string $period, DateTimeImmutable $date, string $mode = 'store'): array
    {
        [$start, $end, $step] = match ($period) {
            'day' => [$date, $date->modify('+1 day'), '+4 hours'],
            'week' => [$date->modify('monday this week'), $date->modify('monday next week'), '+1 day'],
            'month' => [$date->modify('first day of this month'), $date->modify('first day of next month'), '+7 days'],
            'year' => [$date->setDate((int) $date->format('Y'), 1, 1), $date->setDate((int) $date->format('Y') + 1, 1, 1), '+1 month'],
        };
        $start = $start->setTime(0, 0);
        $end = $end->setTime(0, 0);
        $utc = new DateTimeZone('UTC');
        $buckets = [];
        $products = [];
        $daily = [];
        $now = now($date->getTimezone());

        for ($interval = $start; $interval < $end; $interval = $until) {
            $until = min($interval->modify($step), $end);
            $last = $until->modify('-1 day');
            $buckets[] = [
                'label' => match ($period) {
                    'day' => $interval->format('H:i').'–'.$until->modify('-1 minute')->format('H:i'),
                    'week' => $this->dayLabel($interval),
                    'month' => $interval->format('j').'–'.$last->format('j').' '.self::MONTHS[(int) $interval->format('n')],
                    'year' => self::MONTHS[(int) $interval->format('n')],
                },
                'count' => 0,
                'revenue' => 0,
                'started' => $interval <= $now,
            ];
        }

        $intervalProducts = array_fill(0, count($buckets), []);
        $orders = Order::forSalesMode($mode)
            ->where('paid_at', '>=', $start->setTimezone($utc)->format('Y-m-d H:i:s'))
            ->where('paid_at', '<', $end->setTimezone($utc)->format('Y-m-d H:i:s'))
            ->orderByDesc('paid_at')->orderByDesc('id')
            ->select('id', 'paid_at', 'subtotal', 'items')->cursor();

        foreach ($orders as $order) {
            $day = $order->paid_at->toImmutable()->setTimezone($date->getTimezone());
            $index = match ($period) {
                'day' => intdiv((int) $day->format('G'), 4),
                'week' => (int) $day->format('N') - 1,
                'month' => intdiv((int) $day->format('j') - 1, 7),
                'year' => (int) $day->format('n') - 1,
            };
            $buckets[$index]['count']++;
            $buckets[$index]['revenue'] += $order->subtotal;
            $items = $order->items ?? [];
            $this->addProductTotals($products, $items);
            $this->addProductTotals($intervalProducts[$index], $items);

            $key = $day->format('Y-m-d');
            $daily[$key] ??= ['label' => $this->dayLabel($day).' '.$day->format('Y'), 'count' => 0, 'revenue' => 0, 'products' => []];
            $daily[$key]['count']++;
            $daily[$key]['revenue'] += $order->subtotal;
            $this->addProductTotals($daily[$key]['products'], $items);
        }

        $sortProducts = fn (array $left, array $right) =>
            ($right['revenue'] <=> $left['revenue']) ?: strnatcasecmp($left['name'], $right['name']);
        $startedIntervals = array_sum(array_column($buckets, 'started'));
        $ranking = $this->productRanking($products, array_slice($intervalProducts, 0, $startedIntervals));
        usort($products, $sortProducts);
        foreach ($daily as &$dayTotals) {
            usort($dayTotals['products'], $sortProducts);
            $dayTotals['units'] = array_sum(array_column($dayTotals['products'], 'units'));
        }
        unset($dayTotals);
        $last = $end->modify('-1 day');

        return [
            'label' => $period === 'day'
                ? $this->dayLabel($start).' '.$start->format('Y')
                : $this->dayLabel($start).' '.$start->format('Y').' – '.$this->dayLabel($last).' '.$last->format('Y'),
            'previous' => $start->modify('-1 day')->format('Y-m-d'),
            'next' => $end->format('Y-m-d'),
            'buckets' => $buckets,
            'products' => $products,
            'ranking' => $ranking,
            'trend_buckets' => array_slice($buckets, 0, $startedIntervals),
            'unit_peak' => max([1, ...array_map(fn (array $product) => max([0, ...$product['trend']]), $ranking)]),
            'daily' => $daily,
            'units' => array_sum(array_column($products, 'units')),
            'count' => array_sum(array_column($buckets, 'count')),
            'revenue' => array_sum(array_column($buckets, 'revenue')),
        ];
    }
    // END Rekap penjualan

    private function productRanking(array $sales, array $intervalProducts): array
    {
        $catalog = [];
        foreach (Product::query()->select('id', 'name', 'status')->cursor() as $product) {
            $catalog['id:'.$product->id] = [
                'name' => $product->name,
                'status' => $product->status === 'active' ? 'Aktif' : 'Draf',
            ];
        }

        $ranking = [];
        foreach ($catalog + $sales as $key => $product) {
            $ranking[] = [
                'name' => $product['name'],
                'status' => $product['status'] ?? 'Di luar katalog',
                'units' => $sales[$key]['units'] ?? 0,
                'orders' => $sales[$key]['orders'] ?? 0,
                'revenue' => $sales[$key]['revenue'] ?? 0,
                'trend' => array_map(fn (array $interval) => $interval[$key]['units'] ?? 0, $intervalProducts),
            ];
        }

        usort($ranking, fn (array $left, array $right) =>
            ($right['units'] <=> $left['units']) ?: ($right['revenue'] <=> $left['revenue'])
                ?: strnatcasecmp($left['name'], $right['name']));

        return $ranking;
    }

    // START Agregasi per parfum
    private function addProductTotals(array &$products, array $items): void
    {
        $seen = [];
        foreach ($items as $item) {
            $id = $item['product_id'] ?? null;
            $name = trim($item['name'] ?? '');
            $units = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $price = filter_var($item['price'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
            if ($units === false || $price === false || ($id === null && $name === '')) {
                continue;
            }

            $key = $id === null ? 'name:'.$name : 'id:'.$id;
            $products[$key] ??= ['name' => $name ?: 'Parfum #'.$id, 'units' => 0, 'orders' => 0, 'revenue' => 0];
            $products[$key]['units'] += $units;
            $products[$key]['revenue'] += $units * $price;
            if (!isset($seen[$key])) {
                $products[$key]['orders']++;
                $seen[$key] = true;
            }
        }
    }
    // END Agregasi per parfum

    private function dayLabel(DateTimeImmutable $date): string
    {
        return $date->format('j').' '.self::MONTHS[(int) $date->format('n')];
    }
}
