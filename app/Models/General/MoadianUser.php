<?php

namespace App\Models\General;

use App\Filters\Filterable;
use App\Models\MoadianToken;
use App\Models\Scopes\SelfAdminScope;
use App\ModelsScope\Traits\DomainScopeTrait;
use App\Traits\Models\HasAdmin;
use App\Traits\Models\HasComment;
use App\Traits\Models\Uri;
use App\Traits\Models\View;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy([SelfAdminScope::class])]
class MoadianUser extends Model
{
    use Uri, View, Filterable, DomainScopeTrait, HasAdmin;

    protected $route_name = 'moadian_users';

    protected $guarded = [];

    protected $appends = [
        'test_uri'
    ];
    // {{dont_delete_this_comment}}


    public static $statusList = [
        ['id' => 'enable', 'name' => 'فعال'],
        ['id' => 'disable', 'name' => 'غیر فعال'],

    ];

    protected static function boot()
    {
        parent::boot();


        static::creating(function (MoadianUser $moadianUser) {
            $moadianUser->setAttribute('admin_id', auth('admin')->id());
        });
    }

    public function scopeAsOptions(Builder $query)
    {
        return $query->select('id', 'name');
    }

    public function getStatusFaAttribute()
    {

        return optional(collect(self::$statusList)
            ->where('id', $this->getAttribute('status'))
            ->first())['name'];
    }


    public function getTestUriAttribute()
    {
        return route('moadian_users.test', $this->id);
    }

    public function getIsValidLastTokenAttribute()
    {
        return $this->tokens->sortByDesc('created_at')->first()?->is_expired;
    }


    public function getLastTokenAttribute()
    {
        return $this->tokens->sortByDesc('created_at')->first();
    }

    /**
     * Define a one-to-many relationship to MoadianToken.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function tokens()
    {
        return $this->hasMany(MoadianToken::class, 'moadian_user_id');
    }


}
