<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** One message in a person's AI assistant chat (Website CMS). Archived when they start a new chat. */
class AiAssistantMessage extends Model
{
    protected $fillable = ['organization_id', 'admin_id', 'role', 'content', 'change_set', 'changes', 'is_error', 'archived_at'];

    protected $casts = ['changes' => 'array', 'is_error' => 'boolean', 'archived_at' => 'datetime'];

    /** The current (not archived) chat of one person in one school. */
    public function scopeCurrentChat(Builder $query, int $organizationId, int $adminId): Builder
    {
        return $query->where('organization_id', $organizationId)->where('admin_id', $adminId)->whereNull('archived_at');
    }
}
