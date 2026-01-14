<aside id="logo-sidebar" class="sidebar fixed top-16 left-0 z-40 w-64 h-screen -translate-x-full border-r border-gray-200 md:translate-x-0 dark:border-gray-700 transition-all duration-500" aria-label="Sidebar">
    <div class="h-full px-1 pb-4 overflow-y-auto bg-white dark:bg-[#202020] duration-500 -mt-2">
        @if (!empty($routeName))
            @foreach($routeName as $menu)
                <ul class="space-y-2 text-sm font-medium">
                    @if (!empty($menu['getPermissionSubmenus']) && count($menu['getPermissionSubmenus']) > 0)
                        {{-- Menu with Submenus --}}
                        <li class="relative w-[248px] overflow-hidden group mt-2">
                            @php
                                $isMenuActive = Request::is($menu['url'].'*');
                            @endphp
                            <input type="checkbox" class="peer absolute top-0 inset-x-0 w-full h-8 opacity-0 z-10 cursor-pointer" {{ $isMenuActive ? 'checked' : '' }}>

                            {{-- Arrow Icon (Left) --}}
                            <div class="absolute top-3 left-1 transition-transform duration-500 rotate-0 peer-checked:rotate-90 z-0">
                                <svg class="w-2.5 h-2.5 {{ $isMenuActive ? 'text-white' : 'text-gray-800 dark:text-white' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 10 16">
                                    <path d="M3.414 1A2 2 0 0 0 0 2.414v11.172A2 2 0 0 0 3.414 15L9 9.414a2 2 0 0 0 0-2.828L3.414 1Z"/>
                                </svg>
                            </div>

                            {{-- Menu Header --}}
                            <div class="flex items-center p-1 peer duration-500 rounded-sm {{ $isMenuActive ? 'border-[#007741] bg-[#00a55b] border-2 text-white' : 'group-hover:bg-gray-100 dark:group-hover:bg-[#303030]' }}">
                                {{-- Icon from Database --}}
                                <div class="size-6 ml-0 {{ $isMenuActive ? 'text-white' : 'text-black dark:text-white' }}">
                                    @if(!empty($menu['icon']))
                                        {!! $menu['icon'] !!}
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                            <path d="M19.5 21a3 3 0 0 0 3-3v-4.5a3 3 0 0 0-3-3h-15a3 3 0 0 0-3 3V18a3 3 0 0 0 3 3h15ZM1.5 10.146V6a3 3 0 0 1 3-3h5.379a2.25 2.25 0 0 1 1.59.659l2.122 2.121c.14.141.331.22.53.22H19.5a3 3 0 0 1 3 3v1.146A4.483 4.483 0 0 0 19.5 9h-15a4.483 4.483 0 0 0-3 1.146Z" />
                                        </svg>
                                    @endif
                                </div>
                                <span class="flex-1 ms-3 whitespace-nowrap {{ $isMenuActive ? 'text-white' : 'text-black dark:text-white' }}">
                                    {{ $menu['menu_name'] }}
                                </span>
                            </div>

                            {{-- Submenus --}}
                            @foreach($menu['getPermissionSubmenus'] as $submenu)
                                <ul class="bg-gray-100 dark:bg-[#232323] overflow-hidden transition-all duration-500 max-h-0 peer-checked:max-h-96">
                                    @php
                                        $isSubmenuActive = Request::is($menu['url'].'/'.$submenu['url'].'*');
                                    @endphp
                                    <li>
                                        <a class="flex items-center w-full p-1 transition rounded-sm {{ $isSubmenuActive ? 'border-[#007741] bg-[#00a55b] border-2 border-red-500 text-white' : 'text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-[#303030]' }}" href="{{ '/'.$menu['url'].'/'.$submenu['url'] }}">
                                            {{-- Submenu Icon from Database --}}
                                            @if(!empty($submenu['icon']))
                                                <div class="size-5 mr-2 {{ $isSubmenuActive ? 'text-white' : 'text-black dark:text-white' }}">
                                                    {!! $submenu['icon'] !!}
                                                </div>
                                            @else
                                                <span class="ml-12"></span>
                                            @endif
                                            {{ $submenu['name'] ?? $submenu['submenu_name'] ?? '' }}
                                        </a>
                                    </li>
                                </ul>
                            @endforeach
                        </li>
                    @else
                        {{-- Menu without Submenus --}}
                        <li class="mt-2">
                            @php
                                $isMenuActive = Request::is($menu['url']) || Request::is($menu['url'].'/*');
                            @endphp
                            <a class="flex items-center p-1 rounded-sm {{ $isMenuActive ? 'border-[#007741] bg-[#00a55b] border-2 text-white' : 'text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-[#303030]' }}" href="{{ '/'.$menu['url'] }}">
                                {{-- Icon from Database --}}
                                <div class="size-6 ml-2.5 {{ $isMenuActive ? 'text-white' : 'text-black dark:text-white' }}">
                                    @if(!empty($menu['icon']))
                                        {!! $menu['icon'] !!}
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                            <path d="M19.5 21a3 3 0 0 0 3-3v-4.5a3 3 0 0 0-3-3h-15a3 3 0 0 0-3 3V18a3 3 0 0 0 3 3h15ZM1.5 10.146V6a3 3 0 0 1 3-3h5.379a2.25 2.25 0 0 1 1.59.659l2.122 2.121c.14.141.331.22.53.22H19.5a3 3 0 0 1 3 3v1.146A4.483 4.483 0 0 0 19.5 9h-15a4.483 4.483 0 0 0-3 1.146Z" />
                                        </svg>
                                    @endif
                                </div>
                                <span class="flex-1 ms-1 whitespace-nowrap">
                                    {{ $menu['menu_name'] }}
                                </span>
                            </a>
                        </li>
                    @endif
                </ul>
            @endforeach
        @endif
    </div>
</aside>
