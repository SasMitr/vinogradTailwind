<?php

namespace App\Models\Shop;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class Ignore extends Model
{
    protected $table = 'vinograd_ignores';
    protected $fillable = ['phone', 'email', 'note'];

    protected $casts = [
        'phone' => 'array',
    ];

    protected function date(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->created_at->isoFormat('D MMMM YYYY года'),
        );
    }

    public static function add($fields): Ignore
    {
        $ignor = new static;
        $ignor->phone = $fields->phone;
        $ignor->email = $fields->email;
        $ignor->note = $fields->note;
        $ignor->is_blocked = 1;
        $ignor->save();

        return $ignor;
    }

    public function edit($fields)
    {
        $this->phone = $fields->phone;
        $this->email = $fields->email;
        $this->note = $fields->note;
        $this->is_blocked = 1;
        $this->save();
    }

    public function toggleStatus()
    {
        $this->is_blocked = !$this->is_blocked;
        $this->save();
    }

    public function scopeBlocked (Builder $query): Builder
    {
        return $query->where('is_blocked', 1);
    }

    public static function isIgnore($email, $phone)
    {
        if (static::getBlockedIgnore($email, $phone)) {
            throw ValidationException::withMessages(['ВНИМАНИЕ!<br>Заказчик заблокирован']);
        }
    }

    public static function getIgnore($email, $phone)
    {
        return static::get($email, $phone)
            ->first();
    }
    public static function getBlockedIgnore($email, $phone)
    {
        return static::get($email, $phone)
            ->blocked()
            ->first();
    }

    private static function get($email, $phones): Builder
    {
        return  self::query()
            ->where(function ($query) use ($email, $phones) {
                if (filled($email)) {
                    $query->orWhere('email', $email);
                }

                foreach ($phones as $phone) {
                    $query->orWhere('phone', 'like', '%' . substr(preg_replace('/\D/', '', (string) $phone), -9) . '%');
                }
            });
    }
}
