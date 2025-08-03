<?php

namespace App\Models\General;

use App\Filters\Filterable;
use App\Models\Scopes\SelfAdminScope;
use App\Traits\Models\HasAdmin;
use App\Traits\Models\Uri;
use App\Traits\Models\View;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;
#[ScopedBy([SelfAdminScope::class])]
class CustomerPortal extends Model
{
    use Uri, View, Filterable,HasAdmin;

    protected $route_name = 'customer_portals';

    protected $guarded = [];


    public static $tobList = [
        ['id' => 1, 'name' => 'حقیقی'],
        ['id' => 2, 'name' => 'حقوقی'],
        ['id' => 3, 'name' => ' مشاركت مدنی'],
        ['id' => 4, 'name' => 'اتباع غیر ایرانی'],
        ['id' => 5, 'name' => 'مصرف كننده نهایی'],
    ];
    protected static function boot()
    {
        parent::boot();


        static::creating(function (CustomerPortal $customerPortal) {
            $customerPortal->setAttribute('admin_id', auth('admin')->id());
        });
    }
    public static function scopeAsOption($query)
    {
        return $query->select('id', 'name');
    }
    public function getTobFaAttribute()
    {
        return  collect(self::$tobList)
            ->where('id', $this->getAttribute('Tob'))
            ->first()['name'];
    }
    // {{dont_delete_this_comment}}
}
