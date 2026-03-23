@php
    $group = \App\Models\Settings\Group_Item_Menu::where('default', true)->first();
    $items_menu = $group->items->where('item_menu_id', null);
@endphp
<footer>
    <div class="pt-20 pb-10 bg-gray-900">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap">
                <div class="w-full lg:w-1/3 mb-16 lg:mb-0">
                    <a class="inline-block mb-3 text-white text-3xl font-bold leading-none" href="/">
                        <img class="mb-3 h-12" src="{{ asset('images/logos/'.env('APP_NAME').'.png') }}" alt="{{ env('APP_NAME') }}" width="auto">
                    </a>
                    <p class="mb-4 max-w-sm text-gray-400 leading-loose">Precisão e confiança em cada análise.</p>
                    <div>
                        <a class="inline-block w-10 mr-2 p-2 bg-gray-800 hover:bg-gray-700 rounded" href="https://www.facebook.com/ProlabBiotecnologia" aria-label="Facebook" target="_blank">
                            <svg class="mx-auto" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M12.4986 19V11.7022H14.995L15.3695 8.85725H12.4986V7.04118C12.4986 6.21776 12.7308 5.65661 13.936 5.65661L15.4706 5.65599V3.11138C15.2052 3.07756 14.2942 3 13.2339 3C11.0198 3 9.50399 4.32557 9.50399 6.75942V8.85725H7V11.7022H9.50399V19H12.4986Z" fill="#9CA3AF"/>
                                <mask id="mask0" mask-type="alpha" maskUnits="userSpaceOnUse" x="7" y="3" width="9" height="16">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12.4986 19V11.7022H14.995L15.3695 8.85725H12.4986V7.04118C12.4986 6.21776 12.7308 5.65661 13.936 5.65661L15.4706 5.65599V3.11138C15.2052 3.07756 14.2942 3 13.2339 3C11.0198 3 9.50399 4.32557 9.50399 6.75942V8.85725H7V11.7022H9.50399V19H12.4986Z" fill="white"/>
                                </mask>
                                <g mask="url(#mask0)"></g>
                            </svg>
                        </a>
                        <a class="inline-block w-10 p-2 bg-gray-800 hover:bg-gray-700 rounded" href="https://www.instagram.com/prolabbiotecnologia/" aria-label="Instagram" target="_blank">
                            <svg class="mx-auto" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M6.96724 2H15.0325C17.7717 2 20.0001 4.22841 20 6.96735V15.0327C20 17.7716 17.7717 20 15.0325 20H6.96724C4.22831 20 2 17.7717 2 15.0327V6.96735C2 4.22841 4.22831 2 6.96724 2ZM15.0326 18.403C16.8911 18.403 18.4031 16.8911 18.4031 15.0326H18.403V6.96735C18.403 5.10903 16.891 3.59705 15.0325 3.59705H6.96724C5.10892 3.59705 3.59705 5.10903 3.59705 6.96735V15.0326C3.59705 16.8911 5.10892 18.4031 6.96724 18.403H15.0326ZM6.28571 11.0001C6.28571 8.40055 8.4005 6.28571 11 6.28571C13.5995 6.28571 15.7143 8.40055 15.7143 11.0001C15.7143 13.5996 13.5995 15.7143 11 15.7143C8.4005 15.7143 6.28571 13.5996 6.28571 11.0001ZM7.90898 11C7.90898 12.7044 9.29568 14.0909 11 14.0909C12.7043 14.0909 14.091 12.7044 14.091 11C14.091 9.29553 12.7044 7.90891 11 7.90891C9.29557 7.90891 7.90898 9.29553 7.90898 11Z" fill="#9CA3AF"/>
                                <mask id="mask0" mask-type="alpha" maskUnits="userSpaceOnUse" x="2" y="2" width="18" height="18">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.96724 2H15.0325C17.7717 2 20.0001 4.22841 20 6.96735V15.0327C20 17.7716 17.7717 20 15.0325 20H6.96724C4.22831 20 2 17.7717 2 15.0327V6.96735C2 4.22841 4.22831 2 6.96724 2ZM15.0326 18.403C16.8911 18.403 18.4031 16.8911 18.4031 15.0326H18.403V6.96735C18.403 5.10903 16.891 3.59705 15.0325 3.59705H6.96724C5.10892 3.59705 3.59705 5.10903 3.59705 6.96735V15.0326C3.59705 16.8911 5.10892 18.4031 6.96724 18.403H15.0326ZM6.28571 11.0001C6.28571 8.40055 8.4005 6.28571 11 6.28571C13.5995 6.28571 15.7143 8.40055 15.7143 11.0001C15.7143 13.5996 13.5995 15.7143 11 15.7143C8.4005 15.7143 6.28571 13.5996 6.28571 11.0001ZM7.90898 11C7.90898 12.7044 9.29568 14.0909 11 14.0909C12.7043 14.0909 14.091 12.7044 14.091 11C14.091 9.29553 12.7044 7.90891 11 7.90891C9.29557 7.90891 7.90898 9.29553 7.90898 11Z" fill="white"/>
                                </mask>
                                <g mask="url(#mask0)"></g>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="w-full lg:w-2/3 lg:pl-16 flex flex-wrap justify-between">
                    @foreach ($items_menu as $item_menu)
                        @if ($item_menu->type == 'menu')
                            <div class="w-full md:w-1/3 lg:w-auto mb-16 md:mb-0">
                                <h3 class="mb-6 text-md font-bold" style="color: #60A7AA">{{ $item_menu->title }}</h3>
                                <ul>
                                    @foreach($item_menu->itemsMenu->sortBy('display_order') as $item)
                                        @if ($item->type != 'menu')
                                            <li class="{{ !$loop->last ? 'mb-4':'' }}">
                                                <a class="text-gray-400 hover:text-gray-300" href="{{ $item->type == 'link' ? $item->link : '/' . ($item->page->prefix_slug->count() > 0 ? implode('/', $item->page->prefix_slug->pluck('slug')->toArray()) . '/' . $item->page->slug : $item->page->slug) }}">
                                                    {{ $item->title }}
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @endforeach
                    <div class="w-full md:w-1/3 lg:w-auto">
                        <h3 class="mb-6 text-md font-bold" style="color: #60A7AA">Endereço</h3>
                        <ul>
                            <li class="mb-4">
                                <a class="text-sm text-gray-400 hover:text-gray-300" href="https://maps.app.goo.gl/ZkBZMVe6TD8jgJaP9">
                                    R. Ângelo Máglio, 65 - Vila Yara, Osasco<br> - SP, 06020-020
                                </a>
                            </li>
                        </ul>
                        <h3 class="mb-6 text-md font-bold" style="color: #60A7AA">Contato</h3>
                        <ul>
                            <li class="mb-4">
                                <a class="text-sm text-gray-400 hover:text-gray-300" href="tel:01136854003">
                                    (11) 3685-4003
                                </a>
                            </li>
                            <li>
                                <a class="text-sm text-gray-400 hover:text-gray-300" href="https://wa.me/+5511969170479">
                                    (11) 96917-0479
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <p class="lg:text-center text-sm text-gray-400 border-t border-gray-800 pt-6 mt-8 flex justify-between">
                <span>Todos os direito reservados © 2024 - {{ env('APP_NAME') }}</span>
                <a href="https://impetussistemas.com.br" target="_blank" aria-label="Impetus Sistemas">
                    <svg xmlns="http://www.w3.org/2000/svg" width="9" height="20" viewBox="0 0 9 20" fill="none">
                        <g clip-path="url(#clip0_8_84)">
                            <path d="M0.219727 4.23124V6.66667H8.99991V0H4.45097C2.11414 0 0.219727 1.89441 0.219727 4.23124Z" fill="white"></path>
                            <path d="M8.99991 15.7689V13.3335H0.219727V20.0002H4.76867C7.1055 20.0002 8.99991 18.1058 8.99991 15.7689Z" fill="#03B7FC"></path>
                        </g>
                        <defs>
                            <clipPath id="clip0_8_84">
                                <rect width="8.78018" height="20" fill="white" transform="translate(0.219727)"></rect>
                            </clipPath>
                        </defs>
                    </svg>
                </a>
            </p>
        </div>
    </div>
</footer>
