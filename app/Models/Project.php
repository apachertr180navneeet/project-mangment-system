<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }

    public function modules()
    {
        return $this->hasMany(ProjectModule::class);
    }

    public function milestones()
    {
        return $this->hasMany(Milestone::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function tests()
    {
        return $this->hasMany(ProjectTest::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(ProjectFeedback::class);
    }

    public function addons()
    {
        return $this->hasMany(ProjectAddon::class);
    }

    public function financials(): array
    {
        $total = (float) $this->amount;
        $paid = (float) $this->payments()->where('status', 'Confirmed')->sum('amount');
        $expenses = (float) $this->expenses()->sum('amount');

        return [
            'total_amount' => $total,
            'confirmed_payments' => $paid,
            'remaining_balance' => max(0, $total - $paid),
            'total_expenses' => $expenses,
            'profit' => $paid - $expenses,
        ];
    }
}
