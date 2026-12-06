<?php

namespace App\Models;

use Framework\Core\Model;

class Property extends Model
{
    protected static ?string $tableName = 'properties';

    public ?int $id = null;
    public ?int $userId = null;
    public ?string $title = null;
    public ?int $price = null;
    public ?string $location = null;
    public ?string $description = null;
    public ?int $rooms = null;
    public ?int $baths = null;
    public ?int $size = null;
    public ?int $propertyTypeId = null;
    public ?string $styleOfHome = null;

    protected static ?array $fillable = [
        'title',
        'price',
        'location',
        'description',
        'rooms',
        'baths',
        'size',
        'propertyTypeId',
        'styleOfHome',
    ];

    public function propertyType(): ?PropertyType
    {
        return $this->getOneRelated(PropertyType::class);
    }
}
