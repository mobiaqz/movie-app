<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="index.html" class="app-brand-link">
            <span class="app-brand-logo demo">
                <svg width="32" height="22" viewBox="0 0 32 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M0.00172773 0V6.85398C0.00172773 6.85398 -0.133178 9.01207 1.98092 10.8388L13.6912 21.9964L19.7809 21.9181L18.8042 9.88248L16.4951 7.17289L9.23799 0H0.00172773Z"
                        fill="#7367F0" />
                    <path
                        opacity="0.06"
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M7.69824 16.4364L12.5199 3.23696L16.5541 7.25596L7.69824 16.4364Z"
                        fill="#161616" />
                    <path
                        opacity="0.06"
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M8.07751 15.9175L13.9419 4.63989L16.5849 7.28475L8.07751 15.9175Z"
                        fill="#161616" />
                    <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M7.77295 16.3566L23.6563 0H32V6.88383C32 6.88383 31.8262 9.17836 30.6591 10.4057L19.7824 22H13.6938L7.77295 16.3566Z"
                        fill="#7367F0" />
                </svg>
            </span>
            <span class="app-brand-text demo menu-text fw-bold">Vuexy</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="ti menu-toggle-icon d-none d-xl-block ti-sm align-middle"></i>
            <i class="ti ti-x d-block d-xl-none ti-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-smart-home"></i>
                <div>داشبورد</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('profile') ? 'active' : '' }}">
            <a href="{{ route('profile') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-user"></i>
                <div>پروفایل</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <a href="{{ route('settings.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-settings"></i>
                <div>تنظیمات</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">مدیریت محتوا</span>
        </li>

        <li class="menu-item {{ request()->routeIs('movies.*') ? 'active' : '' }}">
            <a href="{{ route('movies.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-movie"></i>
                <div>فیلم ها</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <a href="{{ route('categories.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-category"></i>
                <div>دسته‌بندی فیلم‌ها</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('cast.*') ? 'active' : '' }}">
            <a href="{{ route('cast.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-users"></i>
                <div>بازیگران و کارگردان‌ها</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('news.*') ? 'active' : '' }}">
            <a href="{{ route('news.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-news"></i>
                <div>اخبار</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('category_news.*') ? 'active' : '' }}">
            <a href="{{ route('category_news.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-news"></i>
                <div>دسته‌بندی اخبار</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('tags.*') ? 'active' : '' }}">
            <a href="{{ route('tags.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-tag"></i>
                <div>تگ‌ها</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('collection.*') ? 'active' : '' }}">
            <a href="{{ route('collection.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-folder"></i>
                <div>کالکشن‌ها</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('comments.*') ? 'active' : '' }}">
            <a href="{{ route('comments.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-message-circle"></i>
                <div>نظرات</div>
            </a>
        </li>
        
        <li class="menu-item {{ request()->routeIs('gallery.*') ? 'active' : '' }}">
            <a href="{{ route('gallery.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-photo"></i>
                <div>گالری تصاویر</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">کاربران</span>
        </li>

        <li class="menu-item {{ request()->routeIs('admins.*') ? 'active' : '' }}">
            <a href="{{ route('admins.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-user-shield"></i>
                <div>ادمین‌ها</div>
            </a>
        </li>

        <li class="menu-item">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-link border-0 bg-transparent w-100 text-start">
                    <i class="menu-icon tf-icons ti ti-logout"></i>
                    <div>خروج</div>
                </button>
            </form>
        </li>
    </ul>
</aside>
<!-- / Menu -->


<style>
    /* اجبار منو به گرفتن ارتفاع کل صفحه */
    aside#layout-menu.layout-menu {
        height: 100vh !important;
        display: flex !important;
        flex-direction: column !important;
    }

    /* بخش هدر (لوگو) نباید اسکرول بخوره */
    aside#layout-menu .app-brand {
        flex-shrink: 0 !important;
    }

    /* فقط لیست آیتم‌ها اسکرول بخوره */
    aside#layout-menu .menu-inner {
        flex-grow: 1 !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;

        /* استایل اسکرول بار برای فایرفاکس */
        scrollbar-width: thin;
        scrollbar-color: #cccccc transparent;
    }

    /* استایل اسکرول بار برای مرورگرهای کروم، اج و سافاری */
    aside#layout-menu .menu-inner::-webkit-scrollbar {
        width: 6px;
    }

    /* رنگ دستگیره اسکرول (خاکستری کم رنگ) */
    aside#layout-menu .menu-inner::-webkit-scrollbar-thumb {
        background-color: #cccccc;
        border-radius: 10px;
    }

    /* رنگ پس‌زمینه اسکرول بار (شفاف) */
    aside#layout-menu .menu-inner::-webkit-scrollbar-track {
        background: transparent;
    }
</style>