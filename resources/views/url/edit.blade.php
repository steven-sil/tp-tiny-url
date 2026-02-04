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
                    <h1 class="text-2xl font-bold sm:text-3xl ">{{__('New tiny')}}</h1>

                    <form method="post" action="{{ route('url.destroy', $url) }}">
                        @method('DELETE')
                        @csrf
                        <x-danger-button type="submit">
                            {{__('Delete')}}
                        </x-danger-button>
                    </form>
                </div>

                <form action="{{ route('url.update', $url) }}" method="post" class="mx-auto mb-0 mt-2 max-w-2xl space-y-4">
                    <div role="alert" class="rounded border-s-4 border-yellow-500 bg-yellow-50 p-4">
                        <p class="mt-2 text-sm text-yellow-700">
                            {{__('Saving this form will always generate a new tiny link !')}}
                        </p>
                    </div>
                    <div>
                        <label for="url" class="sr-only">{{__('URL')}}</label>

                        <input type="url" name="url"
                               class="w-full rounded-lg border-gray-200 p-4 pe-12 text-sm shadow-sm"
                               placeholder="Enter url"
                               value="{{ $url->url }}"
                        />
                        @error('url')
                        <div class="">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <a class="inline-block rounded border border-neutral-500 bg-neutral-500 px-12 py-3 text-sm font-medium text-white hover:bg-transparent
                            hover:text-neutral-500 focus:outline-none focus:ring active:text-neutral-400"
                           href="{{ route('dashboard') }}"
                        >
                            {{__('Cancel')}}
                        </a>
                        <button class="inline-block rounded border border-green-500 bg-green-500 px-12 py-3 text-sm font-medium text-white hover:bg-transparent
                            hover:text-green-500 focus:outline-none focus:ring active:text-green-400"
                                type="submit"
                        >
                            {{__('Update')}}
                        </button>
                    </div>
                    @csrf
                    @method('PUT')
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
