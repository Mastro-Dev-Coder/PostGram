<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class NoteController extends Controller
{
    public function store(Request $request)
    {
        try {
            $request->merge([
                'note' => $request->filled('note') ? trim($request->note) : null,
                'note_background' => $request->filled('note_background') ? trim($request->note_background) : null,
                'note_emoji' => $request->filled('note_emoji') ? trim($request->note_emoji) : null,
                'gif_url' => $request->filled('gif_url') ? trim($request->gif_url) : null,
                'music_title' => $request->filled('music_title') ? trim($request->music_title) : null,
                'music_artist' => $request->filled('music_artist') ? trim($request->music_artist) : null,
                'music_recording_id' => $request->filled('music_recording_id') ? trim($request->music_recording_id) : null,
                'music_artist_id' => $request->filled('music_artist_id') ? trim($request->music_artist_id) : null,
                'music_preview_url' => $request->filled('music_preview_url') ? trim($request->music_preview_url) : null,
                'music_start_ms' => $request->filled('music_start_ms') ? $request->music_start_ms : null,
            ]);

            $request->validate([
                'note' => ['nullable', 'string', 'max:160'],
                'note_background' => ['nullable', 'string', 'max:255'],
                'note_emoji' => ['nullable', 'string', 'max:32'],
                'gif_url' => ['nullable', 'url', 'max:2048'],
                'music_title' => ['nullable', 'string', 'max:190'],
                'music_artist' => ['nullable', 'string', 'max:190'],
                'music_recording_id' => ['nullable', 'string', 'max:64'],
                'music_artist_id' => ['nullable', 'string', 'max:64'],
                'music_preview_url' => ['nullable', 'url', 'max:2048'],
                'music_start_ms' => ['nullable', 'integer', 'min:0', 'max:30000'],
            ]);

            $hasContent = $request->filled('note') || $request->filled('music_title') || $request->filled('gif_url') || $request->filled('note_emoji');
            if (!$hasContent) {
                return back()->withErrors(['note' => 'Scrivi una nota, seleziona una GIF, uno stato emoji o una musica.'])->withInput();
            }

            Note::create([
                'user_id' => auth()->id(),
                'note' => $request->filled('note') ? $request->note : '',
                'note_background' => $request->filled('note_background') ? $request->note_background : null,
                'note_emoji' => $request->filled('note_emoji') ? $request->note_emoji : null,
                'gif_url' => $request->filled('gif_url') ? $request->gif_url : null,
                'music_title' => $request->music_title,
                'music_artist' => $request->music_artist,
                'music_recording_id' => $request->music_recording_id,
                'music_artist_id' => $request->music_artist_id,
                'music_preview_url' => $request->music_preview_url,
                'music_start_ms' => $request->filled('music_start_ms') ? (int) $request->music_start_ms : 0,
                'expires_at' => now()->addDay(),
            ]);

            if ($request->filled('redirect_to')) {
                $redirectTo = $request->input('redirect_to');
                $appUrl = rtrim(url('/'), '/');
                if (is_string($redirectTo) && Str::startsWith($redirectTo, $appUrl)) {
                    return redirect()->to($redirectTo)->with('success', 'Nota pubblicata!');
                }
            }

            return redirect()->route('messages')->with('success', 'Nota pubblicata!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Errore creazione nota: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Errore durante la pubblicazione della nota. Riprova.'])->withInput();
        }
    }

    public function destroy(Note $note)
    {
        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        $note->delete();

        return redirect()->back()->with('success', 'Nota eliminata.');
    }
}
