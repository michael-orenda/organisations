<?php

return [

    'table' => 'organisations',

    'model' => \Rminchrist\Organisations\Models\Organisation::class,

    'api_middleware' => ['api'],      // e.g. ['api', 'auth:sanctum']
    //'web_middleware' => ['web', 'auth'],

];
