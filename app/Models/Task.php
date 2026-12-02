<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    /**
     * 複数代入可能な属性
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'priority',
    ];

    /**
     * このタスクを所有するユーザーを取得
     */
    public function user(): BelongsTo
=======
    protected $fillable = [
        'title',
        'description',
        'is_completed',
        'user_id',     // ユーザーID
        'category_id', // カテゴリーID
    ];

    // 追加：Taskは1人のUserに属する
    public function user(
    {
        return $this->belongsTo(User::class);
    }

    /**
     * このタスクが属するカテゴリーを取得
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * 優先度のラベルを取得
     */
    public function getPriorityLabelAttribute(): string
    {
        return match ($this->priority) {
            1 => '低',
            2 => '中',
            default => '高',
        };
    }
}
    // 追加：Taskは1つのCategoryに属する
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
