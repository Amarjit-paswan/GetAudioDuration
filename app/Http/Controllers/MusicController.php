<?php

namespace App\Http\Controllers;

use getID3;
use Illuminate\Http\Request;

class MusicController extends Controller
{
    //
    public function uploadAudio(Request $request){

        $request->validate([
            'musicFile' => 'required|file|mimes:mp3'
        ],[
            'musicFile.required' => 'Audio is required.',
            'musicFile.mimes' => 'Audio type must be mp3'
        ]);

        $path = $request->file('musicFile')->store('audios', 'public');

        $fullPath = storage_path('app/public/'. $path);

        $getId3 = new \getID3;
        $file = $getId3->analyze($fullPath);

        $seconds = $file['playtime_seconds'] ?? 0;

        $duration = gmdate("H:i:s", $seconds);

        $minutes = floor($seconds / 60);
        $remainingSeconds = $seconds % 60;

        $duration = "{$minutes} mintues {$remainingSeconds} seconds";

        return redirect()->back()->with('duration', $duration);
    }
}
