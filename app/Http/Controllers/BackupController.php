<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class BackupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $backups = backup::latest()->get();
        return view('it_backup.index', [
            'backups' => $backups,
            'Str' => new Str
        ]);
    }




    public function records(Request $request)
    {
        $query = \App\Models\Backup::query();

        // 🔍 Search by room type or aircon name
        $search = $request->input('search');
        if (!empty($search)) {
            $query->where('drive_name', 'like', "%{$search}%");
        }

        // 🏠 Filter by room type
        $room = $request->input('room');
        if (!empty($room)) {
            $query->where('drive_name', $room);
        }


        // 🏠 Filter by room type
        $backup_by = $request->input('backup_by');
        if (!empty($backup_by)) {
            $query->where('backup_by', $backup_by);
        }

        $backups = $query->get();

        return view('it_backup.records', compact('backups', 'search', 'room', 'backup_by'));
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
            'drive_name'         => 'required|string|max:255',
            'backup_by'      => 'required|string|max:255',
            'disk_size_before' => 'required|string|max:255',
            'disk_size_after' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // ✅ Save record in database
        Backup::create([
            'drive_name'         => $request->drive_name,
            'backup_by'      => $request->backup_by,
            'disk_size_before'      => $request->disk_size_before,
            'disk_size_after'      => $request->disk_size_after,
            'user_id'           => auth()->id(),
        ]);

        return redirect()
            ->route('module.backup.index')
            ->with('success', 'IT Backup saved successfully!');
    }
}
