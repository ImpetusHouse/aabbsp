<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\General\Alerts\Alert;
use App\Models\General\Events\Event;
use App\Models\General\Galleries\Gallery;
use App\Models\General\Magazines\Magazine;
use App\Models\Pages\Page;

class AABBSPController extends Controller{
    public function busca($busca){
        $galleries = Gallery::where('status', true)->whereHas('photos');
        $galleries->where(function($query) use ($busca) {
            $query->where('title', 'like', "%{$busca}%");
        });
        $galleries = $galleries->orderBy('title')->get();

        $events = Event::where('status', true);
        $events->where(function($query) use ($busca) {
            $query->where('title', 'like', "%{$busca}%")
                ->orWhere('content', 'like', "%{$busca}%")
                ->orWhere('time', 'like', "%{$busca}%")
                ->orWhere('local', 'like', "%{$busca}%");
        });
        $events = $events->orderBy('title')->get();

        $alerts = Alert::where('status', true);
        $alerts->where(function($query) use ($busca) {
            $query->where('title', 'like', "%{$busca}%")
                ->orWhere('description', 'like', "%{$busca}%");
        });
        $alerts = $alerts->orderBy('title')->get();

        $magazines = Magazine::where('status', true);
        $magazines->where(function($query) use ($busca) {
            $query->where('title', 'like', "%{$busca}%");
        });
        $magazines = $magazines->orderBy('title')->get();

        $pages = Page::where('status', true);
        $pages->where(function($query) use ($busca) {
            $query->where('title', 'like', "%{$busca}%");
        });
        $pages = $pages->orderBy('title')->get();

        return view('site.pages.aabbsp.busca', compact('galleries', 'events', 'alerts', 'magazines', 'pages'));
    }
}
