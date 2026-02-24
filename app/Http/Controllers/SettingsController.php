<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        
        // Fetch values for Permissions Management
        $roles = ['admin', 'guru', 'kepsek', 'kurikulum', 'siswa'];
        $permissions = \App\Models\Permission::all();
        $rolePermissions = \DB::table('permission_role')->get();

        // Convert to easy access format: $matrix[permission_id][role_name] = true/false
        $matrix = [];
        foreach ($rolePermissions as $rp) {
            $matrix[$rp->permission_id][$rp->role_name] = true;
        }

        return view('settings', compact('settings', 'roles', 'permissions', 'matrix'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'website_name' => 'required|string|max:255',
            'website_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'logo_header_color' => 'nullable|string|max:50',
        ]);

        Setting::updateOrCreate(['key' => 'website_name'], ['value' => $request->website_name]);
        Setting::updateOrCreate(['key' => 'logo_header_color'], ['value' => $request->logo_header_color ?? 'dark']);

        if ($request->hasFile('website_logo')) {
            // Delete old logo if exists
            $oldLogo = Setting::getValue('website_logo');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }

            $path = $request->file('website_logo')->store('logos', 'public');
            Setting::updateOrCreate(['key' => 'website_logo'], ['value' => $path]);
        }

        return redirect()->back()->with('success', 'Settings updated successfully!');
    }

    public function updatePermissions(Request $request)
    {
        if (!auth()->user()->can('permissions.manage')) {
            abort(403);
        }

        // Handle AJAX individual toggle
        if ($request->ajax()) {
            $permissionId = $request->permission_id;
            $roleName = $request->role_name;
            $status = $request->status; // true = attach, false = detach

            if ($status) {
                \DB::table('permission_role')->updateOrInsert([
                    'permission_id' => $permissionId,
                    'role_name' => $roleName,
                ]);
            } else {
                \DB::table('permission_role')->where([
                    'permission_id' => $permissionId,
                    'role_name' => $roleName,
                ])->delete();
            }

            return response()->json(['success' => true, 'message' => 'Permission updated!']);
        }

        $roles = ['admin', 'guru', 'kepsek', 'kurikulum', 'siswa'];
        $permissions = \App\Models\Permission::all();

        // Clear existing permissions
        \DB::table('permission_role')->delete();

        // Save new permissions
        if ($request->has('permissions')) {
            $data = [];
            foreach ($request->permissions as $permissionId => $roleNames) {
                foreach ($roleNames as $roleName => $val) {
                    if (in_array($roleName, $roles)) {
                        $data[] = [
                            'permission_id' => $permissionId,
                            'role_name' => $roleName,
                        ];
                    }
                }
            }
            if (!empty($data)) {
                \DB::table('permission_role')->insert($data);
            }
        }

        return redirect()->back()->with('success', 'Permissions updated successfully!');
    }
}
