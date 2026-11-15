<?php

namespace App\Models;

use Framework\Core\Model;

class PropertyType extends Model
{
    protected static ?string $tableName = 'property_types';

    public ?int $id = null;
    public ?string $name = null;
    public ?string $description = null;

    protected static ?array $fillable = [
        'name',
        'description',
    ];

    /** @return Property[] */
    public function properties(): array
    {
        return $this->getAllRelated(Property::class, 'propertyTypeId');
    }
}
