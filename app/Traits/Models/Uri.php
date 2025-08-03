<?php

namespace App\Traits\Models;

use Illuminate\Support\Str;

trait Uri
{
    public function getRouteName()
    {
        return $this->route_name ?: 'route_name_not_set';
    }

    public function getClassName()
    {
        return Str::snake(class_basename(static::class));
    }

    public function getRouteParameters()
    {

        return blank($this->id) ? [] : [$this->getClassName() => $this->id];
    }

    public function getIndexUriAttribute()
    {
        return route($this->getRouteName() . '.index');
    }

    public function getEditUriAttribute()
    {

        return count($this->getRouteParameters()) != 0 ? route($this->getRouteName() . '.edit', $this->getRouteParameters()) : '';
    }

    public function getDeleteUriAttribute()
    {
        return count($this->getRouteParameters()) != 0 ? route($this->getRouteName() . '.destroy', $this->getRouteParameters()) : '';
    }

    public function getUpdateUriAttribute()
    {

        return count($this->getRouteParameters()) != 0 ? route($this->getRouteName() . '.update', $this->getRouteParameters()) : '';
    }

    public function getStoreUriAttribute()
    {
        return route($this->getRouteName() . '.store');
    }

    public function getShowUriAttribute()
    {
        return count($this->getRouteParameters()) != 0 ? route($this->getRouteName() . '.show', $this->getRouteParameters()) : '';
    }



}
