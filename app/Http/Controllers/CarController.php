<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Http\Requests\CarRequest;

class CarController extends Controller
{

    public function index()
    {
        return Car::paginate(10);
    }

    public function store(CarRequest $request)
    {
        return Car::create($request->validated());
    }

    public function show($id)
    {
        return Car::findOrFail($id);
    }

    public function update(CarRequest $request, Car $Car)
    {
        $Car->fill($request->validated());
        return $Car->save();
    }

    public function destroy(Car $Car)
    {
        if ($Car->delete()) {
            return response()->noContent(); // Возвращает статус 204
        }
        return null;
    }
}
