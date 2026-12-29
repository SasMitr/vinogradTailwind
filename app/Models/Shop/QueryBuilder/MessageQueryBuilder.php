<?php

namespace App\Models\Shop\QueryBuilder;

use App\Models\Shop\Message;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class MessageQueryBuilder extends Builder
{
    private const ADMIN_COLUMNS = [
        'id',
        'parent_id',
        'name',
        'email',
        'phone',
        'message',
        'date_at',
        'mark_as_read',
    ];

    public function adminList(): LengthAwarePaginator
    {
        return $this
            ->select(self::ADMIN_COLUMNS)
            ->whereNull('parent_id')
            ->withCount('children as replies_count')
            // Сначала непрочитанные (0 или NULL), затем прочитанные
            ->orderByRaw('CASE WHEN mark_as_read = 1 THEN 1 ELSE 0 END ASC')
            ->orderByDesc('date_at')
            ->orderByDesc('id')
            ->paginate(30)
            ->withQueryString();
    }

    public function repliesFor(Message $message): Collection
    {
        return $this
            ->select(self::ADMIN_COLUMNS)
            ->where('parent_id', $message->id)
            ->orderBy('date_at')
            ->orderBy('id')
            ->get();
    }

    public function unreadCount(): int
    {
        return $this
            ->whereNull('parent_id')
            ->where(function (Builder $query) {
                $query->where('mark_as_read', Message::UNREAD)
                    ->orWhereNull('mark_as_read');
            })
            ->count();
    }

    public function deleteWithReplies(array $ids): int
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));

        if ($ids === []) {
            return 0;
        }

        $model = $this->getModel();
        $deleted = 0;

        $deleted += $model->newQuery()
            ->whereIn('parent_id', $ids)
            ->delete();

        $deleted += $model->newQuery()
            ->whereIn('id', $ids)
            ->delete();

        return $deleted;
    }
}
