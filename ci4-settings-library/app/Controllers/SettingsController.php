<?php

namespace App\Controllers;

class SettingsController extends BaseController
{
    public function index()
    {
        helper('Settings');

        // Set a new setting
        service('settings')->set('site_name', 'My Awesome Site');

        // Get a setting
        $data['site_name'] = service('settings')->get('site_name');

        return view('settings_view', $data);
    }
}
