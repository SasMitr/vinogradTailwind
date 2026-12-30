<?php

namespace App\Models\Shop;

use App\Models\Shop\QueryBuilder\MessageQueryBuilder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Message extends Model
{
    use Notifiable;

    public const UNREAD = 0;
    public const READ = 1;

    protected $table = 'vinograd_messages';
    public $timestamps = false;
    protected $fillable = ['name', 'email', 'phone', 'message', 'date_at', 'parent_id', 'mark_as_read'];

    protected $casts = [
        'date_at' => 'integer',
        'parent_id' => 'integer',
        'mark_as_read' => 'integer',
    ];

    public function newEloquentBuilder($query): MessageQueryBuilder
    {
        return new MessageQueryBuilder($query);
    }

    public function parent()
    {
        return $this->belongsTo(static::class, 'parent_id', 'id');
    }

    public function children()
    {
        return $this->hasMany(static::class, 'parent_id', 'id');
    }

    public function is_reply()
    {
        return $this->parent ? true : false;
    }

    public function is_answer()
    {
        return $this->children->isNotEmpty();
    }

    public function isRead(): bool
    {
        return (int) $this->mark_as_read === self::READ;
    }

    public function isUnread(): bool
    {
        return !$this->isRead();
    }

    public function routeNotificationForMail($notification)
    {
        return config('main.admin_email');
    }
}
