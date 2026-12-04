<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Shared base for this app's models.
 *
 * CodeIgniter does not copy the primary key into the data array on
 * update(), so a rule such as `is_unique[users.email,id,{id}]` keeps the
 * literal `{id}` and the row being updated counts as its own duplicate.
 * This injects the key so those rules behave as intended.
 */
abstract class BaseModel extends Model
{
    public function update($id = null, $row = null): bool
    {
        if (
            $id !== null
            && ! is_array($id)
            && is_array($row)
            && ! array_key_exists($this->primaryKey, $row)
        ) {
            $row[$this->primaryKey] = $id;
        }

        return parent::update($id, $row);
    }
}
