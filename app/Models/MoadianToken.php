<?php

namespace App\Models;

use App\ModelsScope\Traits\DomainScopeTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class MoadianToken extends Model
{
    use HasFactory, DomainScopeTrait;

    protected $fillable = [
        'token',
        'expired_at',
        'moadian_user_id',
        'domain_id',
    ];
//    protected $casts = [
//        'expired_at' => 'timestamp'
//    ];


//    public function setTokenAttribute($value)
//    {
//        $this->setAttribute('token', Crypt::encryptString($value));
//    }

//    public function getTokenAttribute()
//    {
//
//        return Crypt::decryptString($this->token);
//    }


    public function getIsExpiredAttribute()
    {
        return now()->addMinute()->getTimestampMs() <= (integer)$this->expired_at;
    }


//    public static function createData(array $data)
//    {
//        self::create([
//            'token' => $data['token'],
//            'expired_at' => $data['expired_at'],
//            'moadian_user_id' => $data['moadian_user_id'],
//        ]);
//    }
}
