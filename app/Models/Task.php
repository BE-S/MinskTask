<?php

namespace App\Models;

use App\Enums\Order;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class Task extends Model
{
    use HasFactory, softDeletes, Searchable;

    protected $fillable = [
        "title",
        "description",
        "status",
        "urgency"
    ];

    public static function order($query, string $order)
    {
        return match ($order) {
            Order::OLDEST->value => $query->oldest(),
            default => $query->latest()
        };
    }

    public static function getList($query, string $order, array $filters)
    {
        $tasks = self::order($query, $order);

        foreach ($filters as $key => $value) {
            $tasks = $query->whereIn($key, $value);
        }

        return $tasks;
    }

    public static function getListWithSearchAndPaginate(string $order, array $filters, int $elementsInPage = 15, string $search = "")
    {
        $tasks = strlen($search) ? self::search($search) : self::query();

        $tasks = self::getList($tasks, $order, $filters);

        return $tasks->paginate($elementsInPage)->withQueryString();
    }

    /**
     * Переопределение массива индекса модели по умолчанию
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            "title" => true
        ];
    }
}
