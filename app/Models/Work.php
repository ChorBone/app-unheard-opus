<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    /** @use HasFactory<\Database\Factories\MessageFactory> */
    use HasFactory;
    /**
     * この作品をお気に入り登録しているユーザー（Userモデルとの関係を定義）
     */
    public function favoUser(){
        return $this->belongToMany(User::class,'user_work','work_id','user_id')->WithTimestamps();
    }
}