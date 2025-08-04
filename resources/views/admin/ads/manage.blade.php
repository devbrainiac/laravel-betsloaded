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
                <div class="card">
                    <div class="card-body table-responsive">
                        <table id="adsTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Position</th>
                                    <th>Details</th>
                                    <th>Expiry</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ads as $item)
                                    <tr>
                                        <td>{{ ucfirst($item->type) }}</td>
                                        <td>{{ $item->ads_position ?? 'N/A' }}</td>
                                        <td>{!! formatAdDetails($item) !!}</td>
                                        <td>{{ $item->contract_expiry ? \Carbon\Carbon::parse($item->contract_expiry)->format('Y-m-d') : 'No Expiry' }}</td>
                                        <td>
                                            @php
                                                $status = getAdStatus($item);
                                            @endphp
                                            <span class="badge bg-{{ $status === 'Active' ? 'success' : 'secondary' }}">{{ $status }}</span>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                                    Actions
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <form action="{{ route('admin.ads.updateStatus') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="ad_id" value="{{ $item->id }}">
                                                            <input type="hidden" name="action" value="expire">
                                                            <button type="submit" class="dropdown-item text-warning" onclick="return confirm('Are you sure you want to expire this ad?')">
                                                                <i class="la la-times-circle"></i> Expire
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('admin.ads.updateStatus') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="ad_id" value="{{ $item->id }}">
                                                            <input type="hidden" name="action" value="delete">
                                                            <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this ad?')">
                                                                <i class="la la-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#adsTable').DataTable({
                responsive: true,
                order: [[3, 'desc']], // order by expiry by default
            });
        });
    </script>
@endpush
