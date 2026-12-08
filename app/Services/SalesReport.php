<?php

namespace App\Services;

use App\Models\Order;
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
            'week' => [$date->modify('monday this week'), $date->modify('monday next week'), '+1 day'],
            'month' => [$date->modify('first day of this month'), $date->modify('first day of next month'), '+7 days'],
            'year' => [$date->setDate((int) $date->format('Y'), 1, 1), $date->setDate((int) $date->format('Y') + 1, 1, 1), '+1 month'],
        };
        $start = $start->setTime(0, 0);
        $end = $end->setTime(0, 0);
        $utc = new DateTimeZone('UTC');
        $buckets = [];
        $products = [];

        for ($day = $start; $day < $end; $day = $until) {
            $until = min($day->modify($step), $end);
            $last = $until->modify('-1 day');
            $buckets[] = [
                'label' => match ($period) {
                    'week' => $this->dayLabel($day),
                    'month' => $day->format('j').'–'.$last->format('j').' '.self::MONTHS[(int) $day->format('n')],
                    'year' => self::MONTHS[(int) $day->format('n')],
                },
                'count' => 0,
                'revenue' => 0,
            ];
        }

        $orders = Order::forSalesMode($mode)
            ->where('paid_at', '>=', $start->setTimezone($utc)->format('Y-m-d H:i:s'))
            ->where('paid_at', '<', $end->setTimezone($utc)->format('Y-m-d H:i:s'))
            ->orderByDesc('paid_at')->orderByDesc('id')
            ->select('id', 'paid_at', 'subtotal', 'items')->cursor();

        foreach ($orders as $order) {
            $day = $order->paid_at->toImmutable()->setTimezone($date->getTimezone());
            $index = match ($period) {
                'week' => (int) $day->format('N') - 1,
                'month' => intdiv((int) $day->format('j') - 1, 7),
                'year' => (int) $day->format('n') - 1,
            };
            $buckets[$index]['count']++;
            $buckets[$index]['revenue'] += $order->subtotal;
            $this->addProductTotals($products, $order->items ?? []);
        }

        usort($products, fn (array $left, array $right) =>
            ($right['revenue'] <=> $left['revenue']) ?: strnatcasecmp($left['name'], $right['name']));
        $last = $end->modify('-1 day');

        return [
            'label' => $this->dayLabel($start).' '.$start->format('Y').' – '.$this->dayLabel($last).' '.$last->format('Y'),
            'previous' => $start->modify('-1 day')->format('Y-m-d'),
            'next' => $end->format('Y-m-d'),
            'buckets' => $buckets,
            'products' => $products,
            'count' => array_sum(array_column($buckets, 'count')),
            'revenue' => array_sum(array_column($buckets, 'revenue')),
            'peak' => max(1, ...array_column($buckets, 'revenue')),
        ];
    }
    // END Rekap penjualan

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
