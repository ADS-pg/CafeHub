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
        // Получение настроек в виде коллекции, где ключ - это 'key'
        $settings = Setting::pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        // Валидация основных полей
        $request->validate([
            'phone_number' => 'nullable|string|max:255',
            'logo_path' => 'nullable|image|max:2048',
            'social_links' => 'nullable|json' 
        ]);

        $data = $request->except('_token');

        // Обработка загрузки логотипа
        if ($request->hasFile('logo_path')) {

            // Удаление старого логотип, при его наличии
            $oldLogo = Setting::where('key', 'logo_path')->value('value');
            if($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }

            // Сохранение нового и получение пути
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
