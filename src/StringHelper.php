<?php

namespace MyHelper;

class StringHelper
{
    public static function capitalize($string)
    {
        return ucfirst(strtolower($string));
    }
}
