<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BibleController;
use App\Http\Controllers\HymnController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PresentationController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\AnnouncementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/bible', [BibleController::class, 'index'])->name('bible.index');
    Route::get('/bible/search', [BibleController::class, 'search'])->name('bible.search');
    Route::get('/bible/{bookId}/chapters', [BibleController::class, 'chapters'])->name('bible.chapters');
    Route::get('/bible/{bookId}/chapters/{chapter}/verses', [BibleController::class, 'verses'])->name('bible.verses');

    Route::resource('hymns', HymnController::class);
    Route::resource('media', MediaController::class)->except(['edit', 'update']);
    Route::resource('announcements', AnnouncementController::class);
    Route::post('/announcements/{announcement}/display', [AnnouncementController::class, 'display'])->name('announcements.display');

    Route::get('/presentation', [PresentationController::class, 'index'])->name('presentation.index');
    Route::get('/presentation/display', [PresentationController::class, 'display'])->name('presentation.display');
    Route::get('/presentation/state', [PresentationController::class, 'getState'])->name('presentation.state');
    Route::post('/presentation/send', [PresentationController::class, 'sendToDisplay'])->name('presentation.send');
    Route::post('/presentation/clear', [PresentationController::class, 'clearDisplay'])->name('presentation.clear');
    Route::get('/presentation/verses', [PresentationController::class, 'getVerses'])->name('presentation.verses');
    Route::get('/presentation/chapters', [PresentationController::class, 'getChapters'])->name('presentation.chapters');
    Route::get('/presentation/hymn/{hymn}/sections', [PresentationController::class, 'getHymnSections'])->name('presentation.hymn.sections');
    Route::post('/presentation/headline', [PresentationController::class, 'updateHeadline'])->name('presentation.headline');
    Route::post('/presentation/background', [PresentationController::class, 'updateBackground'])->name('presentation.background');

    Route::get('/playlist', [PlaylistController::class, 'index'])->name('playlist.index');
    Route::get('/playlist/create', [PlaylistController::class, 'create'])->name('playlist.create');
    Route::post('/playlist', [PlaylistController::class, 'store'])->name('playlist.store');
    Route::get('/playlist/{playlist}', [PlaylistController::class, 'show'])->name('playlist.show');
    Route::delete('/playlist/{playlist}', [PlaylistController::class, 'destroy'])->name('playlist.destroy');
    Route::post('/playlist/{playlist}/reorder', [PlaylistController::class, 'reorder'])->name('playlist.reorder');
    Route::delete('/playlist/{playlist}/items/{item}', [PlaylistController::class, 'removeItem'])->name('playlist.item.remove');
    Route::post('/playlist/send-item', [PlaylistController::class, 'sendItem'])->name('playlist.send.item');
    Route::get('/playlist/hymn/{hymn}/sections', [PlaylistController::class, 'getHymnSections'])->name('playlist.hymn.sections');

    Route::get('/manager', [ManagerController::class, 'index'])->name('manager.index');
    Route::get('/manager/hymns/create', [ManagerController::class, 'createHymn'])->name('manager.hymns.create');
    Route::post('/manager/hymns', [ManagerController::class, 'storeHymn'])->name('manager.hymns.store');
    Route::get('/manager/hymns/{hymn}/edit', [ManagerController::class, 'editHymn'])->name('manager.hymns.edit');
    Route::put('/manager/hymns/{hymn}', [ManagerController::class, 'updateHymn'])->name('manager.hymns.update');
    Route::delete('/manager/hymns/{hymn}', [ManagerController::class, 'destroyHymn'])->name('manager.hymns.destroy');
    Route::get('/manager/playlist/create', [ManagerController::class, 'createPlaylist'])->name('manager.playlist.create');
    Route::post('/manager/playlist', [ManagerController::class, 'storePlaylist'])->name('manager.playlist.store');
    Route::get('/manager/announcements/create', [ManagerController::class, 'createAnnouncement'])->name('manager.announcements.create');
    Route::post('/manager/announcements', [ManagerController::class, 'storeAnnouncement'])->name('manager.announcements.store');

    Route::get('/manager/media-list', function () {
        $media = \App\Models\Media::where('mime_type', 'like', 'image/%')
            ->latest()->get()
            ->map(fn($m) => [
                'id'         => $m->id,
                'title'      => $m->title,
                'url'        => asset('storage/' . $m->file_path),
                'usage_type' => $m->usage_type ?? 'background',
            ]);
        return response()->json($media);
    })->name('manager.media.list');

    Route::get('/api/media-url/{id}', function ($id) {
        $media = \App\Models\Media::find($id);
        if (!$media) return response()->json(['url' => null]);
        return response()->json(['url' => asset('storage/' . $media->file_path)]);
    })->name('media.url');

    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
    });

});

require __DIR__.'/auth.php';