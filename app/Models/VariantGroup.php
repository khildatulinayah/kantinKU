<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VariantGroup extends Model
{
    protected $fillable = [
        'menu_id',
        'name',
        'type',
        'is_required',
        'min_selection',
        'max_selection'
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'min_selection' => 'integer',
        'max_selection' => 'integer'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(Variant::class);
    }

    public function availableVariants(): HasMany
    {
        return $this->hasMany(Variant::class)->where('is_available', true);
    }

    public function isSingleChoice(): bool
    {
        return $this->type === 'single';
    }

    public function isMultipleChoice(): bool
    {
        return $this->type === 'multiple';
    }

    public function getValidationRules(): array
    {
        if ($this->isSingleChoice()) {
            return ['required'];
        }

        $rules = [];
        
        if ($this->is_required) {
            $rules[] = 'required';
        }

        if ($this->min_selection > 0) {
            $rules[] = 'min:' . $this->min_selection;
        }

        if ($this->max_selection) {
            $rules[] = 'max:' . $this->max_selection;
        }

        return $rules;
    }
}
