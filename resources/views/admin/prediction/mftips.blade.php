@extends('admin.layouts.app')
@section('panel')

    @push('style')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slim-select/2.9.0/slimselect.min.css">
        <style>
            .ss-main {
                line-height: normal;
                height: auto;
                font-size: .8571em;
                border: 1px solid #e3e3e3;
                border-radius: 30px;
                padding: 10px 18px;
            }
        </style>


        <style>
            .table-option-btn {
                padding: 8px 8px;
                margin: 0;
                background: transparent;
                border: 1px solid #ced4da;
                font-size: 14px;
                border-radius: 5px;
                color: #6c757d;
                line-height: 1;
                transition: all linear 0.3s;
            }

            .table-options input.form-control,
            .table-options select.form-control {
                height: 32px !important;
                border: 1px solid #ced4da !important;
                padding-inline: 12px;
                font-size: 14px;
                color: #6c757d;
            }

            .table-option-btn:hover {
                border-color: #4634ff;
            }

            .table-options select {
                font-size: 14px;
                padding: 8px 8px;
                line-height: 1;
                padding-right: 30px;
                width: max-content !important;
                color: #6c757d;
                background-position: right .5rem center;
                background-blend-mode: hard-light;
            }

            .table-options select:focus,
            .table-options input.form-control:focus {
                box-shadow: none;
                border-color: #4634ff !important;
            }

            .top-filter-title {
                font-size: 13px;
            }

            input[type="range"]:active,
            input[type="range"]:focus {
                box-shadow: none;
            }

            .orientation-sample.portrait {
                width: 40px;
                height: 65px;
                border: 1px solid #cecece;
            }

            .orientation-sample.landscape {
                height: 40px;
                width: 65px;
                border: 1px solid #cecece;
            }

            @media(max-width: 1199px) {
                .table-options select {
                    font-size: 12px;
                    padding: 6px 6px;
                    padding-right: 24px;
                    background-position: right .3rem center;
                }

                .table-option-btn {
                    padding: 6px 6px;
                    font-size: 12px;
                }

                .table-options input.form-control,
                .table-options select.form-control {
                    height: 30px !important;
                    max-width: 140px;
                }
            }
        </style>


    @endpush

    <div class="content">
        <div class="row">
            <div class="col-lg-12">

                @php
                    $request = request();
                    $tableName = 'free_predictions';

                    $tableConfiguration = tableConfiguration($tableName);

                    $columns = collect([
                        prepareTableColumn('id', 'ID'),
                        prepareTableColumn('team_one_name', 'Team 1', '$item->team_one_name', filter: 'text'),
                        prepareTableColumn('team_two_name', 'Team 2', '$item->team_two_name', filter: 'text'),
                        prepareTableColumn('league_name', 'League', '$item->league_name', filter: 'text'),
                        prepareTableColumn('game_date', 'Game Date', filter: 'date'),
                        prepareTableColumn('game_time', 'Game Time'),
                        prepareTableColumn('tip_name', 'Tip', '$item->tip_name', filter: 'text'),
                        prepareTableColumn('odds', 'Odds', filter: 'range'),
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
                                'link' => 'route("admin.prediction.ftipsedit", $item->id)',
                                'icon'=> 'la la-pencil',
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
                                    'data-action' => 'route("admin.prediction.ftipstatus", $item->id)',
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
                                    'data-action' => 'route("admin.prediction.ftipstatus", $item->id)',
                                    'data-question' => 'trans("Are you sure to publish this VIP prediction?")'
                                ]
                            ],

                            [
                                'name' => 'Delete',
                                'show' => 'true',
                                'class' => 'confirmationBtn',
                                'icon' => 'la la-user-times',
                                'attributes' => [
                                    'data-action' => 'route(\'admin.prediction.deletefree\', $item->id)',
                                    'data-question' => 'trans("Are you sure to delete this prediction?")'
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

@push('script')

@endpush