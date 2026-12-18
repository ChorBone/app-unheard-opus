<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable // implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }
    /**
     * このユーザーが登録しているプリセット（Presetモデルとの関係を定義）
     */
    public function savingPresets(){
        return $this->belongToMany(Preset::class,'user_preset','user_id','preset_id')->withTimestamps();
    }
    /**
     * このユーザーがお気に入り登録している作品（Workモデルとの関係を定義）
     */
    public function favoWorks(){
        return $this->belongToMany(Work::class,'user_work','user_id','work_id')->WithTimestamps();
    }
    /**
     * $presetIdで指定されたプリセットを保存する
     *
     * @param int $presetId
     * @return bool
     */
    public function savePreset(int $presetId){
        $exist = $this->is_savingPreset($presetId);
        if($exist){
            return false;
        }else{
            $this->savingPresets()->attach($presetId);
            return true;
        }
    }

    /**
     * $preset_idで指定されたプリセットの保存を取りやめる
     *
     * @param int $presetId
     * @return bool
     */
    public function unsavePreset(int $presetId){
        $exist = $this->is_savingPreset($presetId);
        if($exist){
            $this->savingPrisets()->detach($presetId);
            return true;
        }else{
            return false;
        }
    }

    /**
     * 指定された$presetIdのプリセットをこのユーザーが登録中か調べる
     * 登録中ならtrueを返す。
     *
     * @param int $presetId
     * @return bool
     */
    public function is_savingPreset(int $presetId){
        return $this->savingPresets()->where('preset_id',$presetId)->exist();
    }
    /**
     * $workIdで指定された作品をお気に入り登録する
     *
     * @param int $workId
     * @return bool
     */
    public function favorite(int $workId){
        $exist = $this->is_favoriting($workId);
        if($exist){
            return false;
        }else{
            $this->favoWorks()->attach($workId);
            return true;
        }
    }

    /**
     * $work_idで指定された作品のお気に入り登録を取りやめる
     *
     * @param int $workId
     * @return bool
     */
    public function unfavorite(int $workId){
        $exist = $this->is_favoriting($workId);
        if($exist){
            $this->favoWorks()->detach($workId);
            return true;
        }else{
            return false;
        }
    }

    /**
     * 指定された$workIdの作品をこのユーザーがお気に入り登録しているか調べる
     * 登録中ならtrueを返す。
     *
     * @param int $workId
     * @return bool
     */
    public function is_favoriting(int $workId){
        return $this->favoWorks()->where('work_id',$workId)->exist();
    }
}
