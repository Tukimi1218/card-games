<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'cost', 'name', 'race', 'image', 'description', 'power', 'rare_id', 'bullet_id', 'is_multicolor', 'illust', 'number', 'note'];

    public function civilizations()
    {
        return $this->belongsToMany(Civilization::class, 'card_civilization');
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function rare() {
        return $this->belongsTo(Rare::class);
    }

    public function bullet() {
        return $this->belongsTo(Bullet::class);
    }
}
