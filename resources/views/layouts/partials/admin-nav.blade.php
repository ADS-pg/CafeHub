<nav class="flex-1 px-2 pb-4 space-y-1">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center rounded-md px-2 py-2 text-sm font-medium">
        Дашборд
    </a>
    <a href="{{ route('admin.pages.index') }}" class="{{ request()->routeIs('admin.pages.*') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center rounded-md px-2 py-2 text-sm font-medium">
        Страницы
    </a>
    <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center rounded-md px-2 py-2 text-sm font-medium">
        Настройки сайта
    </a>
    <a href="{{ route('admin.menu-categories.index') }}" class="{{ request()->routeIs('admin.menu-categories.*') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center rounded-md px-2 py-2 text-sm font-medium">
        Категории меню
    </a>
    <a href="{{ route('admin.menu-items.index') }}" class="{{ request()->routeIs('admin.menu-items.*') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center rounded-md px-2 py-2 text-sm font-medium">
        Блюда
    </a>
     <a href="{{ route('home') }}" target="_blank" class="flex items-center px-2 py-2 text-sm font-medium text-gray-600 rounded-md hover:bg-gray-50 hover:text-gray-900 group">
        На сайт
    </a>
</nav>
