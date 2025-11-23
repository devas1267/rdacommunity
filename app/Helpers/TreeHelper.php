<?php

namespace App\Helpers;

use App\Models\User;

class TreeHelper
{
    /**
     * Get network 3-level structure
     */
    public static function generateThreeLevelNetwork(User $user)
    {
        // Level 1
        $level1 = $user->downlines()->with('downlines')->get();

        // Level 2 and 3 automatically loaded using ->with('downlines')

        return $level1;
    }
}
