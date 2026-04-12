<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;

trait ResponseApi
{
    public function success($message, $status = 200)
    {
        return response()->json([
            "status"  => "success",
            "message" => $message
        ]);
    }

    public function error($message, $status = 403)
    {
        Log::critical($message);

        return response()->json([
            "status"  => "error",
            "message" => $message
        ]);
    }
}
