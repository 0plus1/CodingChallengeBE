<?php 

namespace App\Enums; 

enum ShiftTypeEnum:string {
    case Morning = 'morning';
    case Evening = 'evening';
    case Night   = 'night';
}