<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use App\SocialNetwork;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'setting' => SiteSetting::query()->first() ?? new SiteSetting(SiteSetting::defaults()),
            'networks' => SocialNetwork::cases(),
        ]);
    }

    public function update(UpdateSiteSettingRequest $request): RedirectResponse
    {
        $setting = SiteSetting::query()->first() ?? new SiteSetting;
        $setting->fill($request->safe()->except(['social_links']));
        $setting->social_links = array_values($request->validated('social_links') ?? []);
        $setting->save();

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Configurações salvas.');
    }
}
