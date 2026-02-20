<?php

namespace App\Http\Controllers;

use App\Models\Temperature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class TemperatureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $temperatures = Temperature::latest()->get();

        return view('room_temperature.index', [
            'temperatures' => $temperatures,
            'Str' => new Str
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function records(Request $request)
    {
        $query = Temperature::query();

        // 🔍 Search by room type or aircon name
        $search = $request->input('search');
        if (!empty($search)) {
            $query->where('room_code', 'like', "%{$search}%");
        }

        // 🏠 Filter by room type
        $room = $request->input('room');
        if (!empty($room)) {
            $query->where('room_code', $room);
        }

        // 🏠 Filter by Backup By
        $room = $request->input('room');
        if (!empty($room)) {
            $query->where('backup_by', $room);
        }

        $temperatures = $query->get();

        return view('room_temperature.records', compact('temperatures', 'search', 'room'));
    }



    public function edit($id = null)
    {
        $temperature = temperature::find($id);
        if ($temperature) {
            return view('room_temperature.edit', compact('temperature'));
        } else {
            return view('room_temperature.edit');
        }
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_code'   => 'required|string|max:255',
            'temperature' => 'required|numeric',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // ✅ Always initialize first to avoid undefined variable
        $imagePath = null;

        // ✅ Handle file upload if image is provided
        if ($request->hasFile('image') && $request->file('image')->isValid()) {

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('temperature_images'), $imageName);
            $imagePath = "temperature_images/$imageName";
        }

        // ✅ Save the record in the database
        Temperature::create([
            'room_code'   => $request->room_code,
            'temperature' => $request->temperature,
            'user_id'     => auth()->id(), // optional if you have user_id column
            'image_path'  => $imagePath,   // now this is defined
        ]);

        return redirect()
            ->route('module.temperature.index')
            ->with('success', 'Temperature saved successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $temperature = temperature::find($id);
        if ($temperature) {
            $temperature->delete();
            return redirect()->route('module.temperature.index');
        }
    }
}
