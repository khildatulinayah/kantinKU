<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AddonGroup extends Model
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

    public function addons(): HasMany
    {
        return $this->hasMany(Addon::class);
    }

    public function availableAddons(): HasMany
    {
        return $this->hasMany(Addon::class)->where('is_available', true);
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
            return $this->is_required ? ['required'] : ['nullable'];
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
