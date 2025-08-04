@extends('admin.layouts.app')
@section('panel')
    <div class="content">
        <div class="row">
            <div class="col-lg-12">
                @php
                    $request = request();
                    $tableName = 'vip_predictions';

                    $tableConfiguration = tableConfiguration($tableName);

                    $statusOptions = ['Published', 'Unpublish'];

                    $columns = collect([
                        prepareTableColumn('id', 'ID'),
                        prepareTableColumn('game_date', 'Game Date', filter: 'date'),
                        prepareTableColumn('game_type_name', 'Game Type', '$item->gameType->name ?? "N/A"', filter: 'text'),
                        prepareTableColumn('status', 'Status', '$item->status_badge', filter: 'select', filterOptions: $statusOptions, echoable: true),
                        prepareTableColumn('title', 'Title', '$item->ticket_data["title"]', filter: 'text'),
                        prepareTableColumn('odds', 'Odds', '$item->ticket_data["odds"]', filter: 'range'),
                        prepareTableColumn('booking_code', 'Booking Code', '$item->ticket_data["booking_code"]', filter: 'text'),

                    ]);

                    // Precompute the isPublished property for each prediction
                    $predictionsWithStatus = $predictions->map(function($item) {
                        $item->isPublished = pstatus($item->id); // Add isPublished property
                        return $item;
                    });

                    $action = [
                        'name' => 'Action',
                        'style' => 'dropdown',
                        'show' => 'true',
                        'buttons' => [
                            [
                                'name' => 'Edit/Update',
                                'link' => 'route("admin.prediction.vtipsedit", $item->id)',
                                'icon' => 'la la-pencil',
                                'show' => 'true',
                            ],
                            [
                                'name' => 'Unpublish',
                                'show' => function($item) {
                                    return $item->isPublished; // Show if published (status = 1)
                                },
                                'class' => 'confirmationBtn',
                                'icon' => 'la la-user-times',
                                'attributes' => [
                                    'data-action' => 'route("admin.prediction.vtipstatus", $item->id)',
                                    'data-question' => 'trans("Are you sure to unpublish this VIP prediction?")'
                                ]
                            ],

                            [
                                'name' => 'Publish',
                                'show' => function($item) {
                                    return !$item->isPublished; // Show if published (status = 1)
                                },
                                'class' => 'confirmationBtn',
                                'icon' => 'la la-user-times',
                                'attributes' => [
                                    'data-action' => 'route("admin.prediction.vtipstatus", $item->id)',
                                    'data-question' => 'trans("Are you sure to publish this VIP prediction?")'
                                ]
                            ],


                            [
                                'name' => 'Delete',
                                'show' => 'true',
                                'class' => 'confirmationBtn',
                                'icon' => 'la la-trash',
                                'attributes' => [
                                    'data-action' => 'route("admin.prediction.deletevip", $item->id)',
                                    'data-question' => 'trans("Are you sure to delete this VIP prediction?")'
                                ]
                            ],
                        ],
                    ];

                    if ($tableConfiguration) {
                        $visibleColumns = $tableConfiguration->visible_columns;
                    } else {
                        $visibleColumns = $columns->pluck('id')->toArray();
                    }
                @endphp

                <x-viser_table.table :data="$predictions" :columns="$columns" :action="$action" :columnConfig="true"
                    :tableName="$tableName" :visibleColumns="$visibleColumns"
                    class="table-responsive--md table-responsive" />

                <x-confirmation-modal />


            </div>
        </div>
    </div>
@endsection