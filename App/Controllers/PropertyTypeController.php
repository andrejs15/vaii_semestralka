<?php

namespace App\Controllers;

use App\Models\Property;
use App\Models\PropertyType;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class PropertyTypeController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if (in_array($action, ['index', 'show'], true)) {
            return true;
        }

        return $this->user->isLoggedIn() && $this->user->isAdmin();
    }

    public function index(Request $request): Response
    {
        return $this->html([
            'propertyTypes' => PropertyType::getAll(null, [], 'name ASC'),
        ]);
    }

    public function show(Request $request): Response
    {
        $propertyType = PropertyType::getOne($request->value('id'));

        if ($propertyType === null) {
            return $this->redirect($this->url('propertyType.index'));
        }

        return $this->html([
            'propertyType' => $propertyType,
            'properties' => $propertyType->properties(),
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->html([
            'properties' => Property::getAll(null, [], 'title ASC'),
        ]);
    }

    public function store(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('propertyType.create'));
        }

        $propertyType = new PropertyType();
        $propertyType->setFromRequest($request);
        $propertyType->save();

        $this->syncProperties($propertyType, (array)($request->post('propertyIds') ?? []));

        return $this->redirect($this->url('propertyType.index'));
    }

    public function edit(Request $request): Response
    {
        $propertyType = PropertyType::getOne($request->value('id'));

        if ($propertyType === null) {
            return $this->redirect($this->url('propertyType.index'));
        }

        $selectedPropertyIds = array_map(
            static fn(Property $property) => (int)$property->id,
            $propertyType->properties()
        );

        return $this->html([
            'propertyType' => $propertyType,
            'properties' => Property::getAll(null, [], 'title ASC'),
            'selectedPropertyIds' => $selectedPropertyIds,
        ]);
    }

    public function update(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('propertyType.index'));
        }

        $propertyType = PropertyType::getOne($request->value('id'));

        if ($propertyType === null) {
            return $this->redirect($this->url('propertyType.index'));
        }

        $propertyType->setFromRequest($request);
        $propertyType->save();

        $this->syncProperties($propertyType, (array)($request->post('propertyIds') ?? []));

        return $this->redirect($this->url('propertyType.show', ['id' => $propertyType->id]));
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('propertyType.index'));
        }

        $propertyType = PropertyType::getOne($request->value('id'));

        if ($propertyType !== null) {
            $propertyType->delete();
        }

        return $this->redirect($this->url('propertyType.index'));
    }

    private function syncProperties(PropertyType $propertyType, array $propertyIds): void
    {
        $selectedIds = array_values(array_unique(array_filter(
            array_map('intval', $propertyIds),
            static fn(int $id) => $id > 0
        )));

        $currentlyAssigned = Property::getAll('propertyTypeId = ?', [$propertyType->id]);

        foreach ($currentlyAssigned as $property) {
            if (!in_array((int)$property->id, $selectedIds, true)) {
                $property->propertyTypeId = null;
                $property->save();
            }
        }

        foreach ($selectedIds as $propertyId) {
            $property = Property::getOne($propertyId);

            if ($property !== null && $property->propertyTypeId !== $propertyType->id) {
                $property->propertyTypeId = $propertyType->id;
                $property->save();
            }
        }
    }
}
