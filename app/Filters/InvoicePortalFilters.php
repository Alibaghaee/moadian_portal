<?php

namespace App\Filters;

use App\Filters\QueryFilters;
use App\Filters\Traits\GlobalFilters;
use Illuminate\Database\Eloquent\Builder;

class InvoicePortalFilters extends QueryFilters
{
    use GlobalFilters;

    /**
     * Filter by customer_name.
     *
     * @param string $customer_name
     * @return Builder
     */
    public function customer_name($customer_name)
    {
        return $this->builder->whereHas('header', function (Builder $builder) use ($customer_name) {

            $builder->where('name', 'like', '%' . $customer_name . '%');
        });
    }


    /**
     * Filter by indatim.
     *
     * @param string $indatim
     * @return Builder
     */
    public function indatim($indatim)
    {
        return $this->builder->whereHas('header', function (Builder $builder) use ($indatim) {


            $builder->whereRaw('DATE(Indatim) = ?', $indatim);
        });
    }


    /**
     * Filter by moadian_user_name.
     *
     * @param string $moadian_user_name
     * @return Builder
     */
    public function moadian_user_name($moadian_user_name)
    {
        return $this->builder->whereHas('moadianUser', function (Builder $builder) use ($moadian_user_name) {


            $builder->where('name', 'LIKE', "%$moadian_user_name%");
        });
    }


    /**
     * Filter by created_at.
     *
     * @param string $created_at
     * @return Builder
     */
    public function created_at($created_at)
    {
        return $this->builder->whereRaw('DATE(created_at) = ?', $created_at);
    }

    /**
     * Filter by id.
     *
     * @param string $serial_number
     * @return Builder
     */
    public function serial_number($serial_number)
    {
        return $this->builder->where('serial_number', $serial_number);
    }

    /**
     * Filter by type.
     *
     * @param boolean $type
     * @return Builder
     */
    public function type($type)
    {
        if (isset(json_decode($type)->id)) {

            return $this->builder->where('type', json_decode($type)->id);
        }
        return $this->builder;
    }

    /**
     * Filter by status.
     *
     * @param string $status
     * @return Builder
     */
    public function status($status)
    {
        if (isset(json_decode($status)->id)) {

            return $this->builder->where('status', json_decode($status)->id);
        }
        return $this->builder;
    }

}
