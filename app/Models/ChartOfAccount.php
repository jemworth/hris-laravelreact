<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Chart of accounts model.
 */
class ChartOfAccount extends Model
{
    protected $fillable = ['code', 'name', 'type', 'parent_id'];

    public function parent()
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id');
    }

    public function journalEntryLines()
    {
        return $this->hasMany(JournalEntryLine::class, 'account_id');
    }
}
