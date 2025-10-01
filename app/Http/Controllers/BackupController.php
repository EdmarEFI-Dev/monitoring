<?php

namespace App\Http\Controllers;

use App\Models\backup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class BackupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $backups = backup::get();
        return view('backup.index', compact('backups'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id = null)
    {
        $backup = backup::find($id);
        if ($backup) {
            return view('backup.edit', compact('backup'));
        } else {
            return view('backup.edit');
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
                backup::updateOrCreate([
                    'id' => $request->id
                ], [
                    'user_id' => auth()->user()->id,
                    'disk_code' => $request->disk_code,
                    'current_size' => $request->current_size,
                    'size_after_backup' => $request->size_after_backup,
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
    public function destroy(backup $backup)
    {
        $backup = backup::find($id);
        if ($backup) {
            $backup->delete();
        }
    }
}
