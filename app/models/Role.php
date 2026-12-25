<?php

namespace models;

use classes\Model;

/**
 * @property int RoleTypeID
 * @property string RoleName
 */
class Role extends Model
{
    public static string $primaryKey = 'RoleTypeID';
    public static string $tableName = "roletypes";
}