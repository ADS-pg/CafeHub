<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        // Получение настройек в виде коллекции, где ключ - это 'key'
        $settings = Setting::pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except('_token');

        // Обработка загрузки логотипа
        if ($request->hasFile('logo_path')) {

            // Удаление старого логотип, если он есть
            $oldLogo = Setting::where('key', 'logo_path')->value('value');
            if($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }

            // Сохраняем нового и получение пуиь
            $data['logo_path'] = $request->file('logo_path')->store('site', 'public');
        }

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('status', 'Настойки успешно сохранены.');
    }
}
