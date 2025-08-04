@extends('admin.layouts.app')
@section('panel')

<div class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">

                </br>


                <div class="card-body">
                    <div class="toolbar">
                    </div>
                    <table id="datatable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>League Name</th>
                                <th>Country</th>
                                <th>Season</th>
                                <th>Logo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leaguesData as $league)
                                <tr>
                                    <td>{{ $league['id'] }}</td>
                                    <td>{{ $league['name'] }}</td>
                                    <td>{{ $league['country'] }}</td>
                                    <td>{{ $league['season'] }}</td>
                                    <td><img src="{{ $league['logo'] }}" width="50"></td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- end content-->
            </div>
        </div>
    </div>
</div>

<x-confirmation-modal />

@endsection


@push('script')

    <script>
        $(document).ready(function () {
            $('#datatable').DataTable({
                "pagingType": "full_numbers",
                "lengthMenu": [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ],
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search records",
                }

            });

            var table = $('#datatable').DataTable();
        });
    </script>

@endpush