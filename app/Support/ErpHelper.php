<?php

namespace App\Support;

class ErpHelper
{
    public static function inr(float|int|string|null $amount): string
    {
        return '₹' . number_format((float) ($amount ?? 0), 0, '.', ',');
    }

    public static function badge(string $status): string
    {
        $map = [
            'New' => 'bg-soft-info',
            'Contacted' => 'bg-soft-primary',
            'Follow-up' => 'bg-soft-warning',
            'Quotation Sent' => 'bg-soft-primary',
            'Converted' => 'bg-soft-success',
            'Lost' => 'bg-soft-danger',
            'Active' => 'bg-soft-success',
            'Inactive' => 'bg-soft-secondary',
            'Draft' => 'bg-soft-secondary',
            'Sent' => 'bg-soft-info',
            'Approved' => 'bg-soft-success',
            'Rejected' => 'bg-soft-danger',
            'Planning' => 'bg-soft-info',
            'In Progress' => 'bg-soft-primary',
            'Testing' => 'bg-soft-warning',
            'Client Review' => 'bg-soft-info',
            'On Hold' => 'bg-soft-warning',
            'Completed' => 'bg-soft-success',
            'Delivered' => 'bg-soft-success',
            'Cancelled' => 'bg-soft-danger',
            'To Do' => 'bg-soft-secondary',
            'Review' => 'bg-soft-info',
            'Done' => 'bg-soft-success',
            'Pending' => 'bg-soft-warning',
            'Confirmed' => 'bg-soft-success',
            'Paid' => 'bg-soft-success',
            'Partially Paid' => 'bg-soft-warning',
            'Unpaid' => 'bg-soft-danger',
            'Delayed' => 'bg-soft-danger',
            'Critical' => 'bg-soft-danger',
            'High' => 'bg-soft-warning',
            'Medium' => 'bg-soft-primary',
            'Low' => 'bg-soft-secondary',
        ];
        $cls = $map[$status] ?? 'bg-soft-secondary';

        return '<span class="badge-status ' . $cls . '">' . e($status) . '</span>';
    }

    public static function whatsappUrl(?string $phone, string $message): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if (strlen($digits) === 10) {
            $digits = '91' . $digits;
        }

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($message);
    }
}
