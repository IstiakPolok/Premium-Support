<?php

namespace App\Http\Controllers\AdminSettings;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;

class SettingsCacheController extends Controller
{

    public function admin_Settings_Cache()
    {
        return view('backend.theme-option.cache');
    }

    public function admin_Settings_ConfigClear()
    {
        Artisan::call('config:clear');
        return redirect()->back()->with('success_message', 'Configuration cache has been cleared');
    }

    public function admin_Settings_CacheClear()
    {
        Artisan::call('cache:clear');
        return redirect()->back()->with('success_message', 'Application cache has been cleared');
    }

    public function admin_Settings_RouteClear()
    {
        Artisan::call('route:clear');
        return redirect()->back()->with('success_message', 'Route cache has been cleared');
    }

    public function admin_Settings_ViewClear()
    {
        Artisan::call('view:clear');
        return redirect()->back()->with('success_message', 'View cache has been cleared');
    }

    public function admin_Settings_EventClear()
    {
        Artisan::call('event:clear');
        return redirect()->back()->with('success_message', 'Event cache has been cleared');
    }

    public function admin_Settings_OptimizeClear()
    {
        Artisan::call('optimize:clear');
        return redirect()->back()->with('success_message', 'Optimize cache has been cleared');
    }

    public function admin_Settings_ConfigCache()
    {
        Artisan::call('config:cache');
        return redirect()->back()->with('success_message', 'Configuration cache has been rebuilt');
    }

    public function admin_Settings_CacheCache()
    {
        Artisan::call('cache:cache');
        return redirect()->back()->with('success_message', 'Cache has been rebuilt');
    }

    public function admin_Settings_RouteCache()
    {
        Artisan::call('route:cache');
        return redirect()->back()->with('success_message', 'Route cache has been rebuilt');
    }

    public function admin_Settings_ViewCache()
    {
        Artisan::call('view:cache');
        return redirect()->back()->with('success_message', 'View cache has been rebuilt');
    }

    public function admin_Settings_EventCache()
    {
        Artisan::call('event:cache');
        return redirect()->back()->with('success_message', 'Event cache has been rebuilt');
    }

    public function admin_Settings_Optimize()
    {
        Artisan::call('optimize');
        return redirect()->back()->with('success_message', 'Application cache has been Autoloader Optimized');
    } 
}
