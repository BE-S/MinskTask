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

    public static function order()
    {
        return match ($order ?? Order::NEWER->value) {
            Order::NEWER->value => self::latest(),
            Order::OLDEST->value => self::oldest()
        };
    }

    public static function getList($order, $filters)
    {
        $tasks = self::order($order);

        foreach ($filters as $key => $value) {
            $tasks->whereIn($key, $value);
        }

        return $tasks->paginate(15)->withQueryString();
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
