<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Preset extends Model
{
    /** @use HasFactory<\Database\Factories\PresetFactory> */
    use HasFactory;
    /**
     * このプリセットを登録しているユーザー（Userモデルとの関係を定義）
     */
    public function savedUser(){
        return $this->belongToMany(Preset::class,'user_preset','user_id','preset_id')->withTimestamps();
    }
}
