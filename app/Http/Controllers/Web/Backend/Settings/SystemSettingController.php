<?php

namespace App\Http\Controllers\Web\Backend\Settings;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Devrabiul\ToastMagic\Facades\ToastMagic;

class SystemSettingController extends Controller
{
    /**
     * Display the system settings page.
     *
     * @return View
     */
    public function index() {
        $setting = SystemSetting::latest('id')->first();
        return view('backend.layouts.settings.system_settings', compact('setting'));

    }

    /**
     * Update the system settings.
     *
     * @param Request $request
     * @return RedirectResponse
     */

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable',
            'email' => 'nullable',
            'system_name' => 'nullable',
            'copyright_text' => 'nullable',
            'logo' => 'nullable|mimes:jpeg,jpg,png,ico,svg',
            'favicon' => 'nullable|mimes:jpeg,jpg,png,ico,svg',
            'description' => 'nullable',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $setting = SystemSetting::firstOrNew();
            $setting->title = $request->title;
            $setting->email = $request->email;
            $setting->system_name = $request->system_name;
            $setting->copyright_text = $request->copyright_text;
            $setting->description = $request->description;

            $uploadPath = public_path('uploads');

            // Create uploads folder if it doesn't exist
            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }

            // Handle logo deletion
            if ($request->has('delete_logo') && $request->delete_logo == 'on') {
                if ($setting->logo && File::exists(public_path($setting->logo))) {
                    File::delete(public_path($setting->logo));
                }
                $setting->logo = null;
            }

            // Handle logo upload
            if ($request->hasFile('logo')) {
                if ($setting->logo && File::exists(public_path($setting->logo))) {
                    File::delete(public_path($setting->logo)); // Delete old logo
                }

                $logoName = 'logo_' . time() . '_' . $request->file('logo')->getClientOriginalName();
                $request->file('logo')->move($uploadPath, $logoName);
                $setting->logo = 'uploads/' . $logoName;
            }

            // Handle favicon deletion
            if ($request->has('delete_favicon') && $request->delete_favicon == 'on') {
                if ($setting->favicon && File::exists(public_path($setting->favicon))) {
                    File::delete(public_path($setting->favicon));
                }
                $setting->favicon = null;
            }

            // Handle favicon upload
            if ($request->hasFile('favicon')) {
                if ($setting->favicon && File::exists(public_path($setting->favicon))) {
                    File::delete(public_path($setting->favicon)); // Delete old favicon
                }

                $faviconName = 'favicon_' . time() . '_' . $request->file('favicon')->getClientOriginalName();
                $request->file('favicon')->move($uploadPath, $faviconName);
                $setting->favicon = 'uploads/' . $faviconName;
            }

            $setting->save();

            ToastMagic::success('System Settings Updated Successfully');
            return back();
        } catch (Exception $e) {
            ToastMagic::warning('System Settings Update Failed');
            return back();
        }
    }

}
