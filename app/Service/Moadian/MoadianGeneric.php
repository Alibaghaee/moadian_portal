<?php

namespace App\Service\Moadian;



interface MoadianGeneric
{
    public function setToken();

    public function setHeader();

    public function setBody();

    public function setPayment();
}
