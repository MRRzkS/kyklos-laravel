<?php

namespace App\Support;

/**
 * Money arithmetic for purchase and sales orders.
 *
 * Both order types price their lines identically, so the rule lives here
 * instead of being copied into each controller.
 */
final class OrderTotals
{
    /**
     * @param  array<int, array{quantity: int|string, price: int|float|string, discount_percent: int|float|string}>  $lines
     * @return array{lines: array<int, array<string, mixed>>, subtotal: float, vat_amount: float, grand_total: float}
     */
    public static function calculate(array $lines, float $vatPercent): array
    {
        $pricedLines = [];

        foreach ($lines as $line) {
            $gross = (int) $line['quantity'] * (float) $line['price'];
            $discount = $gross * (float) $line['discount_percent'] / 100;

            $pricedLines[] = [
                'id_item' => $line['id_item'],
                'quantity' => (int) $line['quantity'],
                'price' => round((float) $line['price'], 2),
                'discount_percent' => round((float) $line['discount_percent'], 2),
                'line_total' => round($gross - $discount, 2),
            ];
        }

        $subtotal = round(array_sum(array_column($pricedLines, 'line_total')), 2);
        $vatAmount = round($subtotal * $vatPercent / 100, 2);

        return [
            'lines' => $pricedLines,
            'subtotal' => $subtotal,
            'vat_amount' => $vatAmount,
            'grand_total' => round($subtotal + $vatAmount, 2),
        ];
    }
}
