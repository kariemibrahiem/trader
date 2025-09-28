<?php

namespace App\Enums;

enum UserTypeEnum:string
{
    case Teacher = "teacher";
    case Student = "student";
    case Parent = "parent";
}
