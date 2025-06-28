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
        // Получаем все настройки в виде коллекции, где ключ - это 'key'
        $settings = Setting::pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except('_token');

        // Обрабатываем загрузку логотипа
        if ($request->hasFile('logo_path')) {

            // Удаляем старый логотип, если он есть
            $oldLogo = Setting::where('key', 'logo_path')->value('value');
            if($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }

            // Сохраняем новый и получаем путь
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
