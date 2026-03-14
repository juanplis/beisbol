<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stat extends Model
{
    use HasFactory;

    protected $fillable = [
    'game_id', 'player_id', 'pos', 'action', 'vb', 'ca', 'h', '2h', '3h', 'hr',
    'ba', 'ci', 'bb', 'gp', 'sf', 'k', 'br', 'al', 'ij', 'ja', 'alj', 'jersey_number',
    'in2', 'e2', 'in3', 'e3', 'in4', 'e4', 'in5', 'e5', 'in6', 'e6', 'in7', 'e7', 'in8', 'e8', 'in9', 'e9'
];

    public function game() { return $this->belongsTo(Game::class); }
    public function player() { return $this->belongsTo(Player::class); }
}
