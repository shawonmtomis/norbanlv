<?php
namespace App\Http\Controllers\Api;
use App\Models\VehicleManagement\Vehicle;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class VehicleApiController extends Controller {
    public function index() {
        return Vehicle::all();
    }
    public function show($id) {
        return Vehicle::findOrFail($id);
    }
}
