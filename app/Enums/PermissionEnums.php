<?php

namespace App\Enums;

enum PermissionEnums: string
{
    case User = 'user';
    case Role = 'role';
    case Permission = 'permission';
    case ADMINs = "admins";
    case USERs = "users";

    case TEACHERs = "teachers";

    case FAMILYs = "familys";

    case COUNTRYs = "countrys";

    case EDUCATIONSYSTEMs = "educationsystems";

    case EDUCATIONLEVELs = "educationlevels";

    case SUBJECTs = "subjects";

    case CATEGORYs = "categorys";

    case SUBCATEGORYs = "subcategorys";

    case COURSEs = "courses";

    case LESSONs = "lessons";

    case QUIZs = "quizs";

    case ORDERs = "orders";

    case TRANSACTIONs = "transactions";

    case QUESTIONs = "questions";

    case CONTENTs = "contents";

    case STUDENTs = "students";

    case COURSEDISCOUNTs = "coursediscounts";

    case NOTIFICATIONs = "notifications";


    case CHATSs = "chatss";



























    public function label(): string
    {
        return trns($this->value);
    }

    public function permissions(): array
    {
        return [
            $this->value . "_create",
            $this->value . "_edit",
            $this->value . "_read",
            $this->value . "_delete",
        ];
    }
}
