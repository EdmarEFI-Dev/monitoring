<?php

namespace App\Http\Controllers;

use App\Models\temperature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class TemperatureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $temperatures = temperature::get();
        return view('room_temperature.index', compact('temperatures'));
    }


    /**
     * Show the form for editing the specified resource.
     */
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
            'room_code' => 'required',
            'temperature' => 'required',
            'image' => 'required|file|mimes:jpg,jpeg,png',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::transaction(function () use ($request) {
                temperature::updateOrCreate([
                    'id' => $request->id
                ], [
                    'user_id' => auth()->user()->id,
                    'room_code' => $request->room_code,
                    'temperature' => $request->temperature,
                    'image' => $request->image,
                ]);
            });

        } catch (\Throwable $th) {
            Log::error('Temperature Error', [
                'message' => $th->getMessage(),
                'file' => $th->getFile(),
                'line' => $th->getLine()
            ]);
        }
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
