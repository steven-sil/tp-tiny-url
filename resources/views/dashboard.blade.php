<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between pb-4">
                    <h1 class="text-2xl font-bold sm:text-3xl ">{{__('Your URLs')}}</h1>
                    <a class="inline-block rounded border border-indigo-600 bg-indigo-600 px-12 py-3 text-sm font-medium text-white hover:bg-transparent hover:text-indigo-600 focus:outline-none focus:ring active:text-indigo-500"
                       href="{{ route('url.create') }}"
                    >
                        {{__('New tiny')}}
                    </a>
                </div>

                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y-2 divide-gray-200 bg-white text-sm">
                        <thead class="ltr:text-left rtl:text-right">
                            <tr>
                                <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">{{__('Tiny URL')}}</th>
                                <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">{{__('Url')}}</th>
                                <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">{{__('Clicked')}}</th>
                                <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">{{__('Actions')}}</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse($urls as $url)
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-2 text-gray-700">
                                        <x-primary-button data-clipboard-target="#tiny-{{$url->slug}}" class="mr-3">
                                            {{__('Copy')}}
                                        </x-primary-button>
                                        <span id="tiny-{{$url->slug}}">{{ route('tiny', $url) }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2 text-gray-700">
                                        <a href="{{ $url->url }}" target="_blank">{{ $url->url }}</a>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2 text-gray-700">
                                        {{ $url->count_clicked }} {{ trans_choice('time|times', $url->count_clicked) }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2 text-gray-700">
                                        <x-primary-button>
                                            <a href="{{ route('url.edit', $url) }}">
                                                {{__('Edit')}}
                                            </a>
                                        </x-primary-button>
                                    </td>
                                </tr>
                            @empty
                                <tr class="text-center">
                                    <td colspan="2" class="whitespace-nowrap px-4 py-4 text-gray-700">{{__('No tiny url published.')}}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $urls->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
