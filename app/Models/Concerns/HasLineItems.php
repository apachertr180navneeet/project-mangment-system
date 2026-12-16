<?php

namespace App\Models\Concerns;

trait HasLineItems
{
    public function calculateTotals(): array
    {
        $items = $this->items ?? [];
        $subtotal = collect($items)->sum(fn ($item) => ((float) ($item['qty'] ?? 1)) * ((float) ($item['unit_price'] ?? 0)));
        $discount = (float) ($this->discount ?? 0);
        $taxable = max(0, $subtotal - $discount);
        $gstAmount = $this->gst_enabled ? round($taxable * ((float) ($this->gst_percent ?? 18) / 100)) : 0;
        $grandTotal = $taxable + $gstAmount;

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'taxable' => $taxable,
            'gst_amount' => $gstAmount,
            'grand_total' => $grandTotal,
        ];
    }
}
