@extends('layouts.mimi_theme')

@section('page_title', 'IT Reports')
@section('breadcrumb', 'Mail Queue')

<script src="https://cdn.tailwindcss.com"></script>

@if(config('queue-monitor.ui.refresh_interval'))
    <meta http-equiv="refresh" content="{{ config('queue-monitor.ui.refresh_interval') }}">
@endif

@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <div class="dropdown">
                                <h3 class="card-title dropdown-toggle" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Mail Queue
                                </h3>
                                @include('layouts.dropdown_menus.menu_reports_tech')
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">

                            {{-- <nav class="flex items-center py-4 border-b border-gray-100 dark:border-gray-600">
                                <h1 class="px-4 w-full font-semibold text-lg">
                                    {{ __('Queue Monitor') }}
                                </h1>
                                <div class="w-[24rem] px-4 text-sm text-gray-700 font-light">
                                    Statistics
                                </div>
                            </nav>

                            <main class="flex">

                                <article class="w-full p-4">
                                    <h2 class="mb-4 text-gray-800 text-sm font-medium">
                                        {{ __('Filter') }}
                                    </h2>

                                    @include('queue-monitor::partials.filter', [
                                        'filters' => $filters,
                                    ])

                                    <h2 class="mb-4 text-gray-800 text-sm font-medium">
                                        {{ __('Jobs') }}
                                    </h2>

                                    @include('queue-monitor::partials.table', [
                                        'jobs' => $jobs,
                                    ])

                                    @if(config('queue-monitor.ui.allow_purge'))
                                        <div class="mt-12">
                                            <form action="{{ route('queue-monitor::purge') }}" method="post">
                                                @csrf
                                                @method('delete')
                                                <button class="py-2 px-4 bg-red-50 dark:bg-red-200 hover:dark:bg-red-300 hover:bg-red-100 text-red-800 text-xs font-medium rounded-md transition-colors duration-150">
                                                    {{ __('Delete all entries') }}
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </article>

                                <aside class="flex flex-col gap-4 w-[24rem] p-4">
                                    @foreach($metrics->all() as $metric)
                                        @include('queue-monitor::partials.metrics-card', [
                                            'metric' => $metric,
                                        ])
                                    @endforeach
                                </aside>

                            </main> --}}

                            <nav class="flex items-center py-4 border-b border-gray-100 dark:border-gray-600">
        <h1 class="px-4 w-full font-semibold text-lg">
            @lang('Queue Monitor')
        </h1>
        @if (config('queue-monitor.ui.show_metrics'))
            <div class="w-[24rem] px-4 text-sm text-gray-700 font-light">
                Statistics
            </div>
        @endif
    </nav>

    <main class="flex">

        <article class="w-full p-4">
            <h2 class="mb-4 text-gray-800 text-sm font-medium">
                @lang('Filter')
            </h2>

            @include('queue-monitor::partials.filter', [
                'filters' => $filters,
            ])

            <h2 class="mb-4 text-gray-800 text-sm font-medium">
                @lang('Jobs')
            </h2>

            @include('queue-monitor::partials.table', [
                'jobs' => $jobs,
            ])

            @if(config('queue-monitor.ui.allow_purge'))
                <div class="mt-12">
                    <form action="{{ route('queue-monitor::purge') }}" method="post">
                        @csrf
                        @method('delete')
                        <button class="py-2 px-4 bg-red-50 dark:bg-red-200 hover:dark:bg-red-300 hover:bg-red-100 text-red-800 text-xs font-medium rounded-md transition-colors duration-150">
                            @lang('Delete all entries')
                        </button>
                    </form>
                </div>
            @endif
        </article>

        @if (config('queue-monitor.ui.show_metrics'))
            <aside class="flex flex-col gap-4 w-[24rem] p-4">
                @foreach($metrics->all() as $metric)
                    @include('queue-monitor::partials.metrics-card', [
                        'metric' => $metric,
                    ])
                @endforeach
            </aside>
        @endif

    </main>

                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection

