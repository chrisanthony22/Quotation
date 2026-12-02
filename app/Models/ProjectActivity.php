<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectActivity extends Model
{
    protected $fillable = [
        'project_id', 'quotation_item_id', 'activity_name', 'description',
        'unit', 'contract_quantity', 'unit_rate', 'planned_start',
        'planned_end', 'status',
    ];

    protected $casts = [
        'contract_quantity' => 'decimal:3',
        'unit_rate' => 'decimal:2',
        'planned_start' => 'date',
        'planned_end' => 'date',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function quotationItem(): BelongsTo
    {
        return $this->belongsTo(QuotationItem::class);
    }
}
