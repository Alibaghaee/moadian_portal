<?php

namespace App\Service\Base;


use App\Service\Moadian\MoadianApi;

class ApiServiceFactory
{
    public static function create($type ,$params =null)
    {
        switch ($type) {
            case 'moadian':
                return new MoadianApi($params);
            default:
                throw new \Exception("Unknown service type");
        }
    }


}
