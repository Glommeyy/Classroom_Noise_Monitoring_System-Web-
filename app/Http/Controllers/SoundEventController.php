<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SoundEvent; // ✅ Ensure this is imported

class SoundEventController extends Controller
{
    public function index(Request $request)
    {
        $query = SoundEvent::orderBy('timestamp', 'desc');
    
        if ($request->has('from_date') && $request->has('to_date')) {
            $fromDate = $request->input('from_date');
            $toDate = $request->input('to_date');
    
            if ($fromDate && $toDate) {
                $query->whereBetween('timestamp', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
            }
        }
    
        $soundEvents = $query->get();
    
        return view('homepage', compact('soundEvents'));
    }

    public function destroy($id)
    {
        $event = SoundEvent::findOrFail($id);
        $event->delete();

        return redirect()->route('homepage')->with('success', 'Row deleted successfully.');
    }

    public function index2(Request $request)
    {
        $query = SoundEvent::orderBy('timestamp', 'desc');
    
        if ($request->has('from_date') && $request->has('to_date')) {
            $fromDate = $request->input('from_date');
            $toDate = $request->input('to_date');
    
            if ($fromDate && $toDate) {
                $query->whereBetween('timestamp', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
            }
        }
    
        $soundEvents = $query->get();
    
        return view('homepage-edit', compact('soundEvents'));
    }

    public function updateSubject(Request $request, $id)
    {
        $request->validate([
            'subject' => 'required|string|max:255'
        ]);
    
        $event = SoundEvent::findOrFail($id);
        
        // Disable timestamps update
        $event->timestamps = false;
    
        $event->subject = $request->subject;
        $event->save();
    
        return redirect()->route('homepage')->with('success', 'Subject updated successfully!');
    }
    

}


