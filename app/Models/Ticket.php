<?php

namespace App\Models;

use App\Enums\RoleEnum;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Policies\TicketPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['titulo', 'descripcion', 'prioridad'])]
#[UsePolicy(TicketPolicy::class)]
class Ticket extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $attributes = [
        'estado' => TicketStatus::Abierto->value,
    ];

    protected function casts(): array
    {
        return [
            'estado' => TicketStatus::class,
            'prioridad' => TicketPriority::class,
        ];
    }

    public function scopeVisibleTo(Builder $query, User $user): void
    {
        match ($user->role) {
            RoleEnum::Admin => null,
            RoleEnum::Agente => $query->where(fn ($q) => $q->where('agent_id', $user->id)->orWhereNull('agent_id')),
            RoleEnum::Cliente => $query->where('user_id', $user->id),
        };
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id', 'id');
    }
}
