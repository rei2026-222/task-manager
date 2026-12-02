<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * 複数代入可能な属性
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
    ];

    /**
     * このカテゴリーに属するタスクを取得
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
    // 追加：Categoryは多くのTaskを持つ (1対多)
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
        
}
$table->foreignId('user_id')->constrained()->cascadeOnDelete();
