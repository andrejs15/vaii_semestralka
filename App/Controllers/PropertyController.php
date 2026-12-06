<?php

namespace App\Controllers;

use App\Models\Property;
use App\Models\PropertyType;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class PropertyController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if (in_array($action, ['index', 'show'], true)) {
            return true;
        }

        if (!$this->user->isLoggedIn()) {
            return false;
        }

        if (in_array($action, ['create', 'store', 'mine'], true)) {
            return true;
        }

        if (in_array($action, ['edit', 'update', 'delete'], true)) {
            $property = Property::getOne($request->value('id'));

            if ($property === null) {
                return false;
            }

            return $this->user->isAdmin()
                || (int)$property->userId === $this->user->getId();
        }

        return false;
    }

    public function index(Request $request): Response
    {
        return $this->redirect($this->url('home.index'));
    }

    public function mine(Request $request): Response
    {
        return $this->html([
            'properties' => Property::getAll(
                'userId = ?',
                [$this->user->getId()],
                'id DESC'
            ),
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->html([
            'propertyTypes' => PropertyType::getAll(null, [], 'name ASC'),
        ]);
    }

    public function show(Request $request): Response
    {
        $property = Property::getOne($request->value('id'));

        if ($property === null) {
            return $this->redirect($this->url('home.index'));
        }

        return $this->html([
            'property' => $property,
            'propertyType' => $property->propertyType(),
        ]);
    }

    public function store(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('property.create'));
        }

        $property = new Property();
        $property->setFromRequest($request);
        $property->userId = $this->user->getId();
        $property->save();

        return $this->redirect($this->url('property.mine'));
    }

    public function edit(Request $request): Response
    {
        $property = Property::getOne($request->value('id'));

        if ($property === null) {
            return $this->redirect($this->url('home.index'));
        }

        return $this->html([
            'property' => $property,
            'propertyTypes' => PropertyType::getAll(null, [], 'name ASC'),
        ]);
    }

    public function update(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('home.index'));
        }

        $property = Property::getOne($request->value('id'));

        if ($property === null) {
            return $this->redirect($this->url('home.index'));
        }

        $property->setFromRequest($request);
        $property->save();

        return $this->redirect($this->url('property.mine'));
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('home.index'));
        }

        $property = Property::getOne($request->value('id'));

        if ($property !== null) {
            $property->delete();
        }

        return $this->redirect($this->url('property.mine'));
    }
}
