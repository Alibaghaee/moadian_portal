<?php

namespace App\Models\General;

use App\Filters\Filterable;
use App\Models\Scopes\SelfAdminScope;
use App\Traits\Models\HasAdmin;
use App\Traits\Models\Uri;
use App\Traits\Models\View;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy([SelfAdminScope::class])]
class ProductPortal extends Model
{
    use Uri, View, Filterable, HasAdmin;

    protected $route_name = 'product_portals';

    protected $guarded = [];


    public static $muList = [
        ['id' => '1627', 'name' => 'عدد'],

    ];

    protected static function boot()
    {
        parent::boot();


        static::creating(function (ProductPortal $productPortal) {
            $productPortal->setAttribute('admin_id', auth('admin')->id());
        });
    }

    public static function scopeAsOption($query)
    {
        return $query->select('id', 'Sstt as name');
    }

    public function getMuFaAttribute()
    {

        return optional(collect(self::$muList)
            ->where('id', $this->getAttribute('Mu'))
            ->first())['name'];
    }

    public function scopeWithCode(Builder $query ,$code)
    {
        $query->where('Sstid', $code);
    }

    // {{dont_delete_this_comment}}
}
